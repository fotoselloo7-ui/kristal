<?php

namespace App\Support;

use App\Contracts\LicenseAdapter;
use App\Models\SiteSetting;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Throwable;

final class NetveraLicense implements LicenseAdapter
{
    private const KEY = 'netvera_license';
    private const DAY = 86400;
    private const GRACE = 259200;

    public function __construct(private NetveraClient $client) {}

    public function product(): ?string
    {
        $product = config('kristal.license_product');

        return is_string($product) && $product !== 'netvera-smm-panel'
            && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $product) ? $product : null;
    }

    public function domain(): ?string
    {
        $host = parse_url((string) config('app.url'), PHP_URL_HOST);
        $host = preg_replace('/^www\./', '', strtolower(rtrim((string) $host, '.')));

        return filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) ? $host : null;
    }

    public function details(): array
    {
        $data = $this->state();
        $now = now()->timestamp;
        $status = $data['status'] ?? 'not_configured';
        if ($this->product() === null) {
            $status = 'product_unconfirmed';
        } elseif (! empty($data['encrypted_key']) && ! $this->matches($data)) {
            $status = 'binding_mismatch';
        } elseif (in_array($status, ['active', 'grace'], true)) {
            if (! empty($data['expires']) && $data['expires'] <= $now) {
                $status = 'expired';
            } elseif ($now >= ($data['verified'] ?? 0) + self::GRACE) {
                $status = 'unreachable';
            } elseif ($status === 'active' && $now >= ($data['verified'] ?? 0) + self::DAY) {
                $status = 'verification_due';
            }
        }

        return [
            'status' => $status, 'product' => $this->product(), 'domain' => $this->domain(),
            'hasKey' => ! empty($data['encrypted_key']),
        ] + array_intersect_key($data, array_flip(['id', 'last', 'next', 'expires', 'kind']));
    }

    public function statusMessage(): string
    {
        return match ($this->details()['status']) {
            'active' => 'Doğrulandı', 'grace' => 'Çevrimdışı tolerans', 'expired' => 'Süresi doldu',
            'unreachable' => 'Lisans sunucusuna ulaşılamıyor', 'revoked' => 'İptal edildi',
            'suspended' => 'Askıya alındı', 'domain_mismatch', 'binding_mismatch' => 'Kurulum veya alan adı uyuşmuyor',
            'product_mismatch' => 'Ürün uyuşmuyor', 'busy' => 'Lisans işlemi sürüyor',
            'protocol_error' => 'Lisans sunucusunun yanıtı doğrulanamadı',
            'verification_due' => 'Lisans kontrolü bekleniyor',
            'invalid' => 'Lisans reddedildi',
            'product_unconfirmed' => 'Merkezde doğrulanmış ürün kodu bekleniyor',
            default => 'Lisans etkinleştirilmedi',
        };
    }

    public function activate(string $key): string
    {
        if (! preg_match('/^[a-zA-Z0-9-]{8,128}$/D', $key)) {
            return 'invalid';
        }

        return $this->operate('activate', $key);
    }

    public function check(bool $force = false): string
    {
        return $this->operate('verify', force: $force);
    }

    public function deactivate(): string
    {
        return $this->operate('deactivate');
    }

    private function operate(string $operation, ?string $key = null, bool $force = true): string
    {
        if (! $this->product() || ! $this->domain()) {
            return 'product_unconfirmed';
        }
        if ($operation === 'verify' && ! $force) {
            $data = $this->state();
            if (empty($data['encrypted_key']) || now()->timestamp < ($data['next'] ?? 0)) {
                return $this->details()['status'];
            }
        }

        return DB::transaction(function () use ($operation, $key, $force): string {
            $setting = SiteSetting::firstOrCreate(['key' => self::KEY], ['value' => ['id' => bin2hex(random_bytes(16))]]);
            $setting = SiteSetting::whereKey($setting->id)->lockForUpdate()->firstOrFail();
            $data = $setting->value ?? [];
            $now = now()->timestamp;
            if ($operation === 'verify' && ! $force && $now < ($data['next'] ?? 0)) {
                return $this->details()['status'];
            }
            if ($key === null) {
                if (! $this->matches($data) || empty($data['encrypted_key'])) {
                    return 'not_configured';
                }
                try {
                    $key = Crypt::decryptString($data['encrypted_key']);
                } catch (Throwable) {
                    return 'protocol_error';
                }
            }
            $parameters = [
                'license_key' => $key, 'product_slug' => $this->product(),
                'domain' => $this->domain(), 'install_id' => $data['id'],
            ];
            if ($operation === 'activate') {
                $parameters += [
                    'site_url' => config('app.url'), 'app_version' => config('kristal.version'),
                    'server_ip' => filter_var(gethostbyname(gethostname()), FILTER_VALIDATE_IP) ?: '127.0.0.1',
                    'php_version' => PHP_VERSION,
                ];
            }
            $response = $this->client->send($operation, $parameters);
            $status = $response['status'];
            if ($status === 'active') {
                $kind = is_string($response['kind']) ? strtolower(trim($response['kind'])) : null;
                $expires = $this->expiration($response['expires']);
                if (($response['expires'] && $expires === null) || ($expires === null && $kind !== 'lifetime')) {
                    $status = 'protocol_error';
                } elseif ($expires !== null && $expires <= $now) {
                    $status = 'expired';
                } else {
                    $data = array_replace($data, [
                        'domain' => $this->domain(), 'product' => $this->product(), 'kind' => $expires ? 'term' : 'lifetime',
                        'expires' => $expires, 'verified' => $now,
                        'encrypted_key' => $operation === 'activate' ? Crypt::encryptString($key) : $data['encrypted_key'],
                    ]);
                }
            } elseif ($status === 'deactivated') {
                $setting->update(['value' => ['id' => $data['id'], 'status' => 'not_configured', 'last' => $now]]);
                return $status;
            }
            if ($operation === 'activate' && $status !== 'active' && ! empty($data['encrypted_key'])) {
                return $status;
            }
            if ($operation === 'deactivate' && ! in_array($status, NetveraClient::REJECTIONS, true)) {
                return $status;
            }
            if ($status === 'unreachable' && $operation === 'verify' && $this->matches($data)
                && in_array($data['status'] ?? null, ['active', 'grace'], true)
                && $now < ($data['verified'] ?? 0) + self::GRACE && (empty($data['expires']) || $now < $data['expires'])) {
                $status = 'grace';
            }
            if (! in_array($status, ['active', 'grace', 'unreachable'], true)) {
                unset($data['verified']);
            }
            $setting->update(['value' => array_replace($data, [
                'status' => $status, 'last' => $now,
                'next' => $now + (in_array($status, ['grace', 'unreachable'], true) ? 3600 : self::DAY),
            ])]);

            return $status;
        });
    }

    private function matches(array $data): bool
    {
        return ($data['product'] ?? null) === $this->product() && ($data['domain'] ?? null) === $this->domain();
    }

    private function expiration(mixed $value): ?int
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}(?:[T ].+)?$/D', $value)) {
            return null;
        }
        $date = date_parse($value);
        if ($date['warning_count'] || $date['error_count']) {
            return null;
        }
        try {
            return CarbonImmutable::parse($value, 'UTC')->timestamp;
        } catch (Throwable) {
            return null;
        }
    }

    private function state(): array
    {
        return SiteSetting::where('key', self::KEY)->value('value') ?? [];
    }
}
