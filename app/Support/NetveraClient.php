<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class NetveraClient
{
    public const BASE = 'https://lisans.netvera.tr/api/v1/';
    public const REJECTIONS = ['invalid', 'expired', 'suspended', 'revoked', 'domain_mismatch', 'product_mismatch'];

    public function send(string $operation, array $parameters): array
    {
        try {
            $response = Http::acceptJson()->asJson()->withoutRedirecting()->connectTimeout(4)->timeout(6)
                ->withUserAgent('NetVera-Corporate-CMS')->post(self::BASE.$operation, $parameters);
        } catch (ConnectionException) {
            return $this->failed($operation, 'unreachable');
        }

        $json = $response->json();
        $data = is_array($json['data'] ?? null) ? $json['data'] : (is_array($json) ? $json : []);
        $status = $data['license_status'] ?? $json['license_status'] ?? $data['status'] ?? null;
        if (is_string($status) && in_array($status, self::REJECTIONS, true)) {
            return $this->failed($operation, $status, $response->status());
        }
        if ($response->serverError()) {
            return $this->failed($operation, 'unreachable', $response->status());
        }
        if (! $response->ok() || ! is_array($json)) {
            return $this->failed($operation, 'protocol_error', $response->status());
        }
        if ($operation === 'deactivate' && ($json['success'] ?? null) === true) {
            return ['status' => 'deactivated'];
        }
        if ($operation === 'deactivate') {
            return $this->failed($operation, 'protocol_error', $response->status());
        }
        if ($status !== 'active' || ($json['success'] ?? true) !== true) {
            return $this->failed($operation, 'invalid', $response->status());
        }
        foreach (['product_slug', 'domain', 'install_id'] as $binding) {
            if (array_key_exists($binding, $data) && $data[$binding] !== $parameters[$binding]) {
                return $this->failed($operation, 'binding_mismatch', $response->status());
            }
        }

        // The center may put the license details in a nested "license" object.
        $license = is_array($data['license'] ?? null) ? $data['license'] : (is_array($json['license'] ?? null) ? $json['license'] : []);
        $kind = $data['license_type'] ?? $license['license_type'] ?? $license['type'] ?? $data['type'] ?? null;
        $expires = $data['expires_at'] ?? $license['expires_at'] ?? null;
        if (! $expires && (! is_string($kind) || strtolower(trim($kind)) !== 'lifetime')) {
            Log::notice('NetVera license reply had no readable type or expiry.', ['shape' => $this->shape($json)]);
        }

        return ['status' => 'active', 'kind' => $kind, 'expires' => $expires];
    }

    /** Field names of a reply for diagnosis; only status, type and expiry values are kept. */
    private function shape(array $reply): array
    {
        $shape = [];
        foreach ($reply as $name => $value) {
            $shape[$name] = is_array($value) ? $this->shape($value)
                : (preg_match('/type|status|expir|lifetime|success|plan/i', (string) $name) ? $value : get_debug_type($value));
        }

        return $shape;
    }

    private function failed(string $operation, string $reason, ?int $http = null): array
    {
        Log::notice('NetVera license request did not succeed.', ['operation' => $operation, 'reason' => $reason, 'http_status' => $http]);

        return ['status' => $reason];
    }
}
