<?php
namespace App\Providers\Filament;
use App\Filament\AdminAvatar;
use App\Filament\AdminNavigation;
use App\Filament\AdminSearch;
use App\Filament\Pages\Backups;
use App\Filament\Pages\BrandSettings;
use App\Filament\Pages\EmailSignature;
use App\Filament\Pages\EditProfile;
use App\Filament\Pages\Languages;
use App\Filament\Pages\LicenseManagement;
use App\Filament\Pages\FooterSettings;
use App\Filament\Pages\LocationSettings;
use App\Filament\Pages\SocialSettings;
use App\Filament\Pages\ReviewSettings;
use App\Filament\Pages\SeoAudit;
use App\Filament\Pages\ManagementDashboard;
use App\Filament\Pages\StaticSeo;
use App\Filament\Pages\SystemMail;
use App\Http\Controllers\InquiryDocumentController;
use App\Support\BrandAppearance;
use Filament\Auth\Pages\Login;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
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
        return $panel->default()->id('admin')->path('admin')->login()->profile(EditProfile::class, isSimple: false)
            ->brandName('Kristal Group | Yönetim')
            ->defaultThemeMode(ThemeMode::Dark)
            ->defaultAvatarProvider(AdminAvatar::class)
            ->maxContentWidth(Width::Full)
            ->sidebarWidth('250px')->collapsedSidebarWidth('72px')->sidebarCollapsibleOnDesktop()
            ->navigation(AdminNavigation::build(...))
            ->globalSearch(AdminSearch::class)->globalSearchKeyBindings(['ctrl+k', 'meta+k'])
            ->renderHook(PanelsRenderHook::HEAD_START, fn () => view('filament.theme-default'))
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.kristal-theme', ['appearance' => BrandAppearance::current()]))
            ->renderHook(PanelsRenderHook::GLOBAL_SEARCH_AFTER, fn () => view('filament.topbar-actions'))
            ->renderHook(PanelsRenderHook::TOPBAR_LOGO_AFTER, fn () => view('filament.topbar-breadcrumb'))
            ->renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, fn () => view('filament.login-visual'), scopes: Login::class)
            ->brandLogo(function () {
                $appearance = BrandAppearance::current();
                $logo = $appearance->customImage('admin_logo');
                $source = $logo ?? asset(BrandAppearance::DEFAULT_IMAGES['header_logo']);

                return view('filament.brand-logo', ['appearance' => $appearance, 'source' => $source, 'stockLogo' => $logo === null]);
            })
            ->brandLogoHeight('auto')
            ->favicon(fn () => BrandAppearance::current()->customImage('favicon') ?? asset(BrandAppearance::DEFAULT_IMAGES['favicon']))
            ->multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: config('kristal.require_totp'))
            ->colors(['primary' => Color::hex('#00cdeb')])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->pages([ManagementDashboard::class, Backups::class, BrandSettings::class, StaticSeo::class, Languages::class, SystemMail::class, EmailSignature::class, LicenseManagement::class, LocationSettings::class, SocialSettings::class, FooterSettings::class, ReviewSettings::class, SeoAudit::class])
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
