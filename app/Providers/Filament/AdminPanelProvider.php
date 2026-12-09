<?php
namespace App\Providers\Filament;
use App\Filament\Pages\Backups;
use App\Filament\Pages\BrandSettings;
use App\Filament\Pages\EditProfile;
use App\Filament\Pages\Languages;
use App\Filament\Pages\LicenseManagement;
use App\Filament\Pages\ManagementDashboard;
use App\Filament\Pages\StaticSeo;
use App\Filament\Pages\SystemMail;
use App\Http\Controllers\InquiryDocumentController;
use App\Support\BrandAppearance;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel->default()->id('admin')->path('admin')->login()->profile(EditProfile::class)
            ->brandName('Kristal Group | Yönetim')
            ->defaultThemeMode(ThemeMode::Dark)
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.kristal-theme', ['appearance' => BrandAppearance::current()]))
            ->brandLogo(function () {
                $appearance = BrandAppearance::current();
                $logo = $appearance->customImage('admin_logo');
                $source = $logo ?? asset(BrandAppearance::DEFAULT_IMAGES['header_logo']);

                return view('filament.brand-logo', ['appearance' => $appearance, 'source' => $source, 'stockLogo' => $logo === null]);
            })
            ->brandLogoHeight('auto')
            ->favicon(fn () => BrandAppearance::current()->customImage('favicon') ?? asset(BrandAppearance::DEFAULT_IMAGES['favicon']))
            ->multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: config('kristal.require_totp'))
            ->colors(['primary' => Color::Cyan])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->pages([ManagementDashboard::class, Backups::class, BrandSettings::class, StaticSeo::class, Languages::class, SystemMail::class, LicenseManagement::class])
            ->middleware([EncryptCookies::class, AddQueuedCookiesToResponse::class, StartSession::class,
                AuthenticateSession::class, ShareErrorsFromSession::class, VerifyCsrfToken::class,
                SubstituteBindings::class, DisableBladeIconComponents::class, DispatchServingFilamentEvent::class])
            ->authMiddleware([Authenticate::class])
            ->authenticatedRoutes(function (Panel $panel): void {
                Route::get('/inquiries/{inquiry}/documents/{document}', InquiryDocumentController::class)
                    ->whereNumber('inquiry')
                    ->where('document', '[a-f0-9-]{36}\.(?:pdf|jpe?g|png|webp)')
                    ->middleware($panel->isMultiFactorAuthenticationRequired() ? [$panel->getMultiFactorAuthenticationRequiredMiddleware()] : [])
                    ->name('inquiries.document');
            });
    }
}
