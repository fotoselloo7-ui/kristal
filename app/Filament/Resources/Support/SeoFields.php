<?php

namespace App\Filament\Resources\Support;

use App\Models\MediaAsset;
use App\Support\SiteSeo;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

final class SeoFields
{
    /**
     * Merges edited meta over the stored one. Images shipped with the application live outside the
     * upload disk, so the upload field reports them as empty; keep their path instead of erasing it.
     */
    public static function mergeMeta(array $stored, array $edited): array
    {
        $meta = array_replace($stored, $edited);
        if (blank($meta['og_image'] ?? null) && str_starts_with((string) ($stored['og_image'] ?? ''), 'site/')) {
            $meta['og_image'] = $stored['og_image'];
        }

        return $meta;
    }

    public static function make(string $key, ?Closure $existingImage = null): array
    {
        return [
            TextInput::make($key.'.seo_title')->label('SEO başlığı')->maxLength(70),
            Textarea::make($key.'.seo_description')->label('Meta açıklaması')->maxLength(170),
            TextInput::make($key.'.canonical')->label('Canonical yolu')->placeholder('/hizmetler')->maxLength(190)
                ->rules([fn () => function (string $attribute, mixed $value, Closure $fail): void {
                    if (! SiteSeo::validCanonical($value)) {
                        $fail('Bu siteye ait bir sayfa yolu girin. Örnek /hizmetler');
                    }
                }]),
            Toggle::make($key.'.noindex')->label('Arama motorlarında dizine eklemeyi kapat (noindex)'),
            Select::make($key.'.og_media_id')->label('Kütüphaneden paylaşım görseli')->searchable()
                ->options(fn () => MediaAsset::imageOptions()),
            FileUpload::make($key.'.og_image')->label('Paylaşım görseli yükle')->disk('public')->directory('cms/images')->visibility('public')
                ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])->maxSize(5120)
                ->preventFilePathTampering(allowFilePathUsing: $existingImage),
        ];
    }
}
