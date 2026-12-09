<style>
    .kristal-panel-logo { display: block; width: auto; height: auto; max-width: min(100%, var(--brand-admin-logo-desktop-width, 220px)); max-height: var(--brand-admin-logo-desktop-height, 40px); object-fit: contain; }
    .kristal-panel-logo-stock { mask-image: linear-gradient(to right,transparent,#000 5.8%,#000 94.6%,transparent), linear-gradient(to bottom,transparent,#000 11%,#000 89%,transparent); mask-composite: intersect; }
    @media (max-width: 767px) {
        .kristal-panel-logo { max-width: min(100%, var(--brand-admin-logo-mobile-width, 150px)); max-height: var(--brand-admin-logo-mobile-height, 34px); }
    }
</style>
<img @class(['kristal-panel-logo', 'kristal-panel-logo-stock' => $stockLogo ?? false]) src="{{ $source }}" alt="Kristal Group" style="{{ $appearance->panelCss() }}">
