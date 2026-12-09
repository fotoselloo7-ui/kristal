<script @if($nonce = \Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
    try {
        if (! localStorage.getItem('kristal:admin-theme:v1')) {
            localStorage.setItem('filament:theme:mode', 'dark');
            localStorage.setItem('kristal:admin-theme:v1', '1');
        }
    } catch (error) {
        // The panel's default applies when storage is unavailable.
    }
</script>
