<section class="scroll-mt-32 md:scroll-mt-36 py-12 sm:py-16 md:py-20 bg-[#f8f9fa] font-['Kantumruy_Pro',sans-serif]" id="instore">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 md:px-8 w-full">
        <p class="inline-block text-[#305CDE] text-[clamp(0.875rem,1.1vw,1rem)] font-semibold mb-3 sm:mb-4">{{ __('storefront.store_invitation') }}</p>
        <h2
            class="font-sans text-[clamp(1.5rem,3vw+0.5rem,2.75rem)] text-[#1a1a2e] tracking-normal leading-[1.65] max-w-[560px] mb-4">
            {{ __('storefront.in_store_services') }}</h2>
        <p class="text-[#1a1a2e]/70 text-[clamp(0.875rem,1.1vw,1rem)] leading-[1.75] max-w-xl mb-10 sm:mb-14">
            {{ __('storefront.in_store_intro') }}
        </p>
        @php
            $services = [
                [
                    'id' => 'copy',
                    'title' => __('storefront.copy_print_services'),
                    'desc' => __('storefront.copy_print_intro'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />',
                    'icon_bg' => 'bg-[#d1fae5]',
                    'icon_stroke' => 'stroke-[#065f46]',
                    'items' => [
                        __('storefront.copy_color'),
                        __('storefront.copy_sizes'),
                        __('storefront.copy_duplex'),
                        __('storefront.copy_bulk'),
                        __('storefront.copy_urgent')
                    ],
                    'btn_text' => __('storefront.visit_today'),
                    'btn_url' => '#visit',
                ],
                [
                    'id' => 'try',
                    'title' => __('storefront.try_before_buy'),
                    'desc' => __('storefront.try_before_buy_intro'),
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />',
                    'icon_bg' => 'bg-[#fee2d5]',
                    'icon_stroke' => 'stroke-[#9a3412]',
                    'items' => [
                        __('storefront.try_models'),
                        __('storefront.try_compare'),
                        __('storefront.try_advice')
                    ],
                    'btn_text' => __('storefront.find_store'),
                    'btn_url' => '#visit',
                ]
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($services as $service)
                <div class="bg-white rounded-2xl border border-[#e8ede9] p-5 sm:p-6 md:p-8 flex flex-col hover:shadow-md transition-shadow duration-200">
                    <div class="mb-6">
                        <div class="w-12 h-12 rounded-xl {{ $service['icon_bg'] }} flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 {{ $service['icon_stroke'] }} stroke-[1.8]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                {{-- Strip everything except <path> elements from the icon markup --}}
                                {!! preg_replace('/<(?!\/?path\b)[^>]*>/i', '', $service['icon']) !!}
                            </svg>
                        </div>
                        <h3 class="font-sans text-[clamp(1.15rem,1.8vw+0.5rem,1.4rem)] font-bold text-[#1a1a2e] leading-[1.6] mb-3">{{ $service['title'] }}</h3>
                        <p class="text-[#1a1a2e]/70 text-[clamp(0.875rem,1.05vw,0.95rem)] leading-[1.75]">{{ $service['desc'] }}</p>
                    </div>
                    <ul class="flex flex-col gap-3 flex-1">
                        @foreach ($service['items'] as $item)
                            <li class="flex items-start gap-3 text-[clamp(0.875rem,1.05vw,0.95rem)] leading-[1.7] text-[#1a1a2e]/80">
                                <x-icons.check class="w-4 h-4 mt-1 shrink-0 stroke-[#305CDE] stroke-2" />
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-6 pt-5 border-t border-[#e8ede9]">
                        <a href="{{ $service['btn_url'] }}" class="inline-flex items-center gap-2 text-[#1a1a2e] font-semibold text-sm hover:gap-3 transition-all duration-200">
                            {{ $service['btn_text'] }}
                            <x-icons.arrow-right class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
