{{-- Run before styles and scripts so the first paint already uses the selected theme. --}}
<script @if ($nonce = \Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
    (() => {
        if (window.siteTheme) return;

        const key = 'theme';
        const root = document.documentElement;
        const system = window.matchMedia('(prefers-color-scheme: dark)');
        const normalize = value => value === 'dark' || value === 'light' ? value : null;
        let preference = null;

        try { preference = normalize(localStorage.getItem(key)); } catch {}

        let clearTransition;
        const current = () => preference ?? (system.matches ? 'dark' : 'light');
        const apply = (animate = false) => {
            const before = root.classList.contains('dark');
            const theme = current();
            const after = theme === 'dark';
            const canAnimate = animate && before !== after && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (canAnimate) {
                // Commit the old palette first, then animate only this explicit user toggle.
                root.classList.add('theme-transitioning');
                void root.offsetWidth;
                root.classList.toggle('dark', after);
                clearTimeout(clearTransition);
                clearTransition = setTimeout(() => root.classList.remove('theme-transitioning'), 420);
            } else {
                root.classList.remove('theme-transitioning');
                clearTimeout(clearTransition);
                root.classList.toggle('dark', after);
            }

            root.style.colorScheme = theme;
            // A single event refreshes every switch, regardless of where it is mounted.
            window.dispatchEvent(new CustomEvent('site-theme-changed', { detail: theme }));
        };

        window.siteTheme = {
            current,
            preference: () => preference,
            set(value, { animate = false } = {}) {
                preference = normalize(value);
                // A missing key follows the system; blocked storage still permits in-page toggles.
                try {
                    if (preference) localStorage.setItem(key, preference);
                    else localStorage.removeItem(key);
                } catch {}
                apply(animate);
            },
        };

        system.addEventListener('change', () => {
            if (!preference) apply();
        });
        window.addEventListener('storage', event => {
            if (event.key !== key && event.key !== null) return;
            try {
                if (event.storageArea !== localStorage) return;
            } catch { return; }
            preference = normalize(event.newValue);
            apply();
        });

        apply();
    })();
</script>
