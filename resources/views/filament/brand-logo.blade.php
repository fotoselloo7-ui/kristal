<style>
    .kristal-panel-logo { display: block; width: auto; height: auto; max-width: min(100%, var(--brand-admin-logo-desktop-width, 220px)); max-height: var(--brand-admin-logo-desktop-height, 40px); object-fit: contain; }
    @media (max-width: 767px) {
        .kristal-panel-logo { max-width: min(100%, var(--brand-admin-logo-mobile-width, 150px)); max-height: var(--brand-admin-logo-mobile-height, 34px); }
    }
</style>
<img class="kristal-panel-logo" src="{{ $source }}" alt="Kristal Group" style="{{ $appearance->panelCss() }}">
