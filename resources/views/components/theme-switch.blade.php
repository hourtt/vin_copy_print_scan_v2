{{-- The early head script owns the preference; every copy listens to its updates. --}}
<div class="ts" role="group" aria-label="{{ __('interface.theme') }}"
    x-data="{ theme: window.siteTheme.current() }"
    @site-theme-changed.window="theme = $event.detail">
    {{-- Keep both targets fixed while the decorative knob and icons move underneath. --}}
    @foreach (['light' => __('interface.light_mode'), 'dark' => __('interface.dark_mode')] as $mode => $label)
        <button type="button" class="ts-target" aria-label="{{ $label }}"
            :aria-pressed="theme === '{{ $mode }}'" :aria-disabled="theme === '{{ $mode }}'"
            @click="if (theme !== '{{ $mode }}') window.siteTheme.select('{{ $mode }}')"></button>
    @endforeach
    {{-- grey icons on the track, then the blue knob that reveals white icons --}}
    @foreach (['ts-base', 'ts-knob'] as $layer)
        <span class="ts-layer {{ $layer }}" aria-hidden="true">
            <svg class="ts-sun" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="12" cy="12" r="4.5"/>
                <path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9L7 7M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1"/>
            </svg>
            <svg class="ts-moon" viewBox="0 0 24 24" fill="currentColor">
                <path d="M21 14.5A9 9 0 0 1 9.500 3a9 9 0 1 0 11.5 11.5Z"/>
            </svg>
        </span>
    @endforeach
</div>

@once
<style>
    @property --ts-l { syntax: '<length>'; inherits: false; initial-value: 6px; }
    @property --ts-r { syntax: '<length>'; inherits: false; initial-value: 38px; }

    /* Keep the 40px track centered inside a 44px touch target. */
    .ts { position: relative; width: 72px; height: 44px; flex: none; padding: 0; border: 0;
        border-radius: 99px; }
    .ts-target { position: absolute; inset-block: 0; left: 0; z-index: 1; width: 50%; cursor: pointer; }
    .ts-target + .ts-target { left: 50%; }
    .ts-target[aria-disabled="true"] { cursor: default; }
    .ts-target:focus-visible { border-radius: 99px; outline: 2px solid #0150f5; outline-offset: 2px; }
    .ts-layer { position: absolute; inset: 2px 0; border-radius: inherit; pointer-events: none; }
    .ts-base { background: #fdfdfd; box-shadow: 0 8px 20px rgb(30 60 110 / .15);
        transition: background-color 180ms; }
    .ts-layer svg { position: absolute; top: 11px; width: 18px; height: 18px;
        transform-origin: center;
        transition: transform 240ms cubic-bezier(.65, 0, .35, 1); }
    .ts-sun { left: 11px; }
    .ts-moon { left: 43px; }
    /* The inactive icon lives on the track, outside the clipped white icon layer. */
    .ts-base { color: #59636d; }

    /* the edge facing the direction of travel moves first, the other follows */
    .ts-knob { color: #fff; background: #0150f5; --ts-l: 6px; --ts-r: 38px;
        clip-path: inset(6px var(--ts-r) 6px var(--ts-l) round 14px);
        transition: --ts-l 160ms cubic-bezier(.65, 0, .35, 1),
                    --ts-r 160ms cubic-bezier(.65, 0, .35, 1) 60ms; }

    .dark .ts-base { color: #d4d4d4; background: #141414; box-shadow: 0 8px 20px rgb(0 0 0 / .3); }
    .dark .ts-knob { --ts-l: 38px; --ts-r: 6px;
        transition: --ts-l 160ms cubic-bezier(.65, 0, .35, 1) 60ms,
                    --ts-r 160ms cubic-bezier(.65, 0, .35, 1); }
    .dark .ts-sun { transform: rotate(180deg); }
    .dark .ts-moon { transform: rotate(-20deg); }

    @media (prefers-reduced-motion: reduce) {
        .ts-base, .ts-knob, .ts-layer svg { transition: none !important; }
    }
</style>
@endonce
