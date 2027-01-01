@include('partials.theme-head')

{{-- Feed Filament's native controls without loading the storefront Alpine bundle. --}}
<script @if ($nonce = \Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
    (() => {
        if (window.siteTheme.filamentConnected) return;
        window.siteTheme.filamentConnected = true;

        let explicitFilamentSelection = false;
        document.addEventListener('click', event => {
            if (event.target.closest('.fi-theme-switcher-btn')) {
                explicitFilamentSelection = true;
                setTimeout(() => { explicitFilamentSelection = false; }, 0);
            }
        }, true);

        const syncFilament = () => {
            const mode = window.siteTheme.preference() ?? 'system';
            // Filament reads its own key later in the head and again on Livewire navigation.
            try {
                if (mode === 'system') localStorage.removeItem('filament:theme:mode');
                else localStorage.setItem('filament:theme:mode', mode);
            } catch {}

            if (window.Alpine?.store('theme') !== undefined) {
                window.Alpine.store('theme', window.siteTheme.current());
            }
        };

        syncFilament();
        window.addEventListener('site-theme-changed', syncFilament);
        window.addEventListener('theme-changed', event => {
            if (['light', 'dark', 'system'].includes(event.detail)) {
                window.siteTheme.set(event.detail, { animate: explicitFilamentSelection });
            }
        });
    })();
</script>
