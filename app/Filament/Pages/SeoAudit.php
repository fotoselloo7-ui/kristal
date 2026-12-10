<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ApplicationResource;
use App\Filament\Resources\BlogResource;
use App\Filament\Resources\CatalogResource;
use App\Filament\Resources\CorporateResource;
use App\Filament\Resources\LegalResource;
use App\Filament\Resources\MenuResource;
use App\Filament\Resources\ProductCategoryResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\ReferenceResource;
use App\Filament\Resources\ServiceCategoryResource;
use App\Filament\Resources\ServiceResource;
use App\Models\Content;
use App\Support\SeoAudit as Audit;
use Filament\Pages\Page;

class SeoAudit extends Page
{
    private const RESOURCES = [
        'page' => CorporateResource::class, 'service' => ServiceResource::class, 'product' => ProductResource::class,
        'application' => ApplicationResource::class, 'project' => ProjectResource::class, 'reference' => ReferenceResource::class,
        'post' => BlogResource::class, 'catalog' => CatalogResource::class, 'legal' => LegalResource::class,
        'service-category' => ServiceCategoryResource::class, 'product-category' => ProductCategoryResource::class,
        'menu' => MenuResource::class,
    ];

    protected static ?string $slug = 'seo-denetimi';
    protected static ?string $title = 'SEO Denetimi';
    protected string $view = 'filament.pages.seo-audit';

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
    }

    protected function getViewData(): array
    {
        $audit = Audit::run();

        return ['score' => $audit['score'], 'pages' => $audit['pages'], 'groups' => $audit['issues']->groupBy('check'),
            'editUrl' => fn (?Content $record, string $path): string => $this->editUrl($record, $path)];
    }

    private function editUrl(?Content $record, string $path): string
    {
        $resource = $record ? (self::RESOURCES[$record->type] ?? null) : null;

        return $resource
            ? $resource::getUrl(parameters: ['tableAction' => 'edit', 'tableActionRecord' => $record->id])
            : StaticSeo::getUrl();
    }
}
