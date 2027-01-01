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

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let clearTransition;
        let transitionFrame;
        const current = () => preference ?? (system.matches ? 'dark' : 'light');
        const apply = (animate = false, deferPaint = false) => {
            const before = root.classList.contains('dark');
            const theme = current();
            const after = theme === 'dark';
            const commit = () => {
                root.classList.toggle('dark', after);
                root.style.colorScheme = theme;
                // A single event refreshes every copy of the switch.
                window.dispatchEvent(new CustomEvent('site-theme-changed', { detail: theme }));
            };

            cancelAnimationFrame(transitionFrame);
            clearTimeout(clearTransition);

            if (animate && before !== after && !reducedMotion.matches) {
                root.classList.add('theme-transitioning');
                const finish = () => {
                    // Allow a small buffer after the storefront's 180ms fade or Filament's 400ms fade.
                    clearTransition = setTimeout(() => root.classList.remove('theme-transitioning'), deferPaint ? 200 : 420);
                    commit();
                };

                if (deferPaint) {
                    // Let the browser paint the old palette without forcing a layout on the user page.
                    transitionFrame = requestAnimationFrame(() => {
                        transitionFrame = requestAnimationFrame(finish);
                    });
                } else {
                    // Filament's native handler expects the shared theme to update synchronously.
                    void root.offsetWidth;
                    finish();
                }
            } else {
                root.classList.remove('theme-transitioning');
                commit();
            }
        };

        window.siteTheme = {
            current,
            preference: () => preference,
            select(value) {
                // The active target is a no-op, including when the theme follows the system.
                if (value === current()) return;
                window.siteTheme.set(value, { animate: true, deferPaint: true });
            },
            set(value, { animate = false, deferPaint = false } = {}) {
                preference = normalize(value);
                // A missing key follows the system; blocked storage still permits in-page toggles.
                try {
                    if (preference) localStorage.setItem(key, preference);
                    else localStorage.removeItem(key);
                } catch {}
                apply(animate, deferPaint);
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
