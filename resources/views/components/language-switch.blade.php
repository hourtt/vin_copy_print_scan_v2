@php
        $locales = config('app.locales');
    $activeIndex = array_search(app()->getLocale(), array_keys($locales), true);
@endphp

<div class="language-switch" style="--language-index: {{ $activeIndex === false ? 0 : $activeIndex }}" role="group"
    aria-label="{{ __('interface.language') }}">
    <span class="language-thumb" aria-hidden="true"></span>
    @foreach ($locales as $locale => $language)
        @if (app()->getLocale() === $locale)
            <button type="button" class="language-option is-active" aria-current="true"
                aria-label="{{ $language['label'] }}" disabled>
                <img src="{{ asset('storage/languages/' . $language['icon']) }}" alt="" width="20" height="20">
                <span>{{ $language['short'] }}</span>
            </button>
        @else
            <button type="button" class="language-option" data-locale="{{ $locale }}"
                data-locale-index="{{ $loop->index }}" data-locale-url="{{ route('locale.update') }}"
                aria-label="{{ $language['label'] }}" title="{{ $language['label'] }}">
                <img src="{{ asset('storage/languages/' . $language['icon']) }}" alt="" width="20" height="20"
                    loading="lazy">
                <span>{{ $language['short'] }}</span>
            </button>
        @endif
    @endforeach
</div>

@once
    <style>
        .language-switch {
            position: relative;
            display: inline-grid;
            grid-auto-flow: column;
            grid-auto-columns: 72px;
            padding: 4px;
            background: #fff;
            border-radius: 999px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .10);
        }

        .language-switch .language-thumb {
            position: absolute;
            top: 4px;
            left: 4px;
            width: 72px;
            height: 36px;
            background: #f1f3f5;
            border-radius: 999px;
            transform: translateX(calc(var(--language-index) * 100%));
            transition: transform .25s ease;
            pointer-events: none;
        }

        .language-switch .language-option {
            position: relative;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
            color: #6b7280;
            font-size: 14px;
            white-space: nowrap;
            cursor: pointer;
        }

        .language-switch .language-option.is-active {
            color: #111827;
            font-weight: 600;
            opacity: 1;
            cursor: default;
        }

        .language-switch .language-option img {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            object-fit: cover;
        }

        .dark .language-switch {
            background: #1f2937;
        }

        .dark .language-switch .language-thumb {
            background: #374151;
        }

        .dark .language-switch .language-option {
            color: #9ca3af;
        }

        .dark .language-switch .language-option.is-active {
            color: #f9fafb;
        }
    </style>

    <script>
        // Slides the highlight; your existing handler still changes the language.
        document.addEventListener('click', e => {
            const button = e.target.closest('.language-option[data-locale-index]');
            if (!button) return;
            button.closest('.language-switch')
                .style.setProperty('--language-index', button.dataset.localeIndex);
        }, true);
    </script>
@endonce
