<section class="scroll-mt-32 md:scroll-mt-36 py-12 sm:py-16 md:py-20 bg-white font-['Kantumruy_Pro',sans-serif]" id="products">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 md:px-8 w-full">
        {{-- Section header --}}
        <div class="mb-10 sm:mb-14 md:mb-16">
            <p class="inline-block text-[#305CDE] text-[clamp(0.875rem,1.1vw,1rem)] font-semibold mb-3 sm:mb-4">{{ __('storefront.what_we_sell') }}</p>
            <h2
                class="font-sans text-[clamp(1.5rem,3vw+0.5rem,2.75rem)] text-[#1a1a2e] tracking-normal leading-[1.65] max-w-[560px] mb-4">
                <span class="block pb-1 sm:pb-2">{{ __('storefront.products_heading') }}</span>
                <span class="block">{{ __('storefront.products_summary') }}</span>
            </h2>
            <p class="text-[#1a1a2e]/70 text-[clamp(0.875rem,1.1vw,1rem)] leading-[1.75] max-w-xl">
                {{ __('storefront.products_intro') }}
            </p>
        </div>
        <div class="flex flex-col gap-24">
            @php
                                    $sections = [
                                        [
                                            'id' => 'printers',
                    'title' => __('storefront.printers_tagline'),
                    'subtitle' => __('storefront.printers_section'),
                    'desc' => __('storefront.printers_services_intro'),
                    'items' => [
                        __('storefront.printers_home'),
                        __('storefront.printers_office'),
                        __('storefront.printers_all_in_one'),
                        __('storefront.printers_large_format'),
                    ],
                    'btn_text' => __('storefront.browse_printers'),
                    'btn_url' => route('products.printers.index'),
                    'icon' => 'printer',
                    'icon_label' => __('storefront.printer_types'),
                    'theme' => [
                        'bg' => 'bg-[#1a1a2e]',
                        'circle' => 'bg-[#305CDE] opacity-10',
                        'icon_bg' => 'bg-[#305CDE]/20',
                        'icon_class' => 'stroke-[#9fe1cb]',
                        'label_class' => 'text-white/50'
                    ],
                    'reverse' => false,
                    'secondary_btn' => null,
                ],
                [
                    'id' => 'toners',
                    'title' => __('storefront.ink_tagline'),
                                            'subtitle' => __('storefront.ink_section'),
                                            'desc' => __('storefront.ink_services_intro'),
                                            'items' => [
                                                __('storefront.ink_oem'),
                                                __('storefront.ink_compatible'),
                                                __('storefront.ink_yield'),
                                                __('storefront.ink_available'),
                                            ],
                                            'btn_text' => __('storefront.shop_supplies'),
                                            'btn_url' => route('products.toners.index'),
                                            'icon' => 'toner',
                                            'icon_label' => __('storefront.ink_types'),
                                            'theme' => [
                                                'bg' => 'bg-[#305CDE]',
                                                'circle' => 'bg-[#2a5a3a] opacity-40',
                                                'icon_bg' => 'bg-white/15',
                                                'icon_class' => 'stroke-white/80',
                                                'label_class' => 'text-white/60'
                                            ],
                                            'reverse' => true,
                                            'secondary_btn' => null,
                                        ],
                                        [
                                            'id' => 'paper',
                            'title' => __('storefront.paper_tagline'),
                                            'subtitle' => __('storefront.paper_section'),
                                            'desc' => __('storefront.paper_services_intro'),
                                            'items' => [
                                                __('storefront.paper_copy'),
                                                __('storefront.paper_premium'),
                                                __('storefront.paper_photo'),
                                                __('storefront.paper_specialty'),
                                            ],
                                            'btn_text' => __('storefront.shop_paper'),
                                            'btn_url' => route('products.papers.index'),
                                            'icon' => 'paper',
                                            'icon_label' => __('storefront.paper_sizes'),
                                            'theme' => [
                                                'bg' => 'bg-[#f5f0e8]',
                                                'circle' => 'bg-[#305CDE] opacity-10',
                                                'icon_bg' => 'bg-black/8',
                                                'icon_class' => 'stroke-[#6b5a3e]',
                                                'label_class' => 'text-[#6b5a3e]/60'
                                            ],
                                            'reverse' => false,
                                            'secondary_btn' => null,
                                        ],
                                    ];
            @endphp

            @foreach ($sections as $section)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    {{-- Visual --}}
                    <div class="relative {{ $section['theme']['bg'] }} rounded-2xl sm:rounded-3xl p-6 sm:p-8 md:p-12 flex items-center justify-center min-h-[260px] sm:min-h-[320px] overflow-hidden {{ $section['reverse'] ? 'lg:order-2 order-1' : '' }}">
                        <div class="absolute w-80 h-80 rounded-full {{ $section['theme']['circle'] }} {{ $section['reverse'] ? '-bottom-16 -left-16' : '-top-20 -right-20' }}"></div>
                        <div class="relative z-10 flex flex-col items-center gap-5">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl {{ $section['theme']['icon_bg'] }} flex items-center justify-center">
                                <x-dynamic-component :component="'icons.' . $section['icon']" class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 {{ $section['theme']['icon_class'] }} stroke-[1.6]" />
                            </div>
                            <span class="text-xs tracking-widest uppercase {{ $section['theme']['label_class'] }} text-center max-w-[200px]">{{ $section['icon_label'] }}</span>
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="{{ $section['reverse'] ? 'lg:order-1 order-2' : '' }}">
                        <span class="text-xl tracking-[0.12em] uppercase text-[#305CDE] mb-3 block font-medium">{{ $section['subtitle'] }}</span>
                        <h2 class="font-sans text-[clamp(1.35rem,2.5vw+0.5rem,2.25rem)] text-[#1a1a2e] tracking-normal leading-[1.65] mb-4 sm:mb-6">{!! nl2br(e($section['title'])) !!}</h2>
                        <p class="text-[#1a1a2e]/70 text-[clamp(0.875rem,1.1vw,1rem)] leading-[1.75] mb-6">{{ $section['desc'] }}</p>
                        <ul class="flex flex-col gap-3 mb-8">
                            @foreach ($section['items'] as $item)
                                <li class="flex gap-3 items-start text-[clamp(0.875rem,1.05vw,0.95rem)] leading-[1.7] text-[#1a1a2e]/80">
                                    <span class="mt-2 w-2 h-2 rounded-full bg-[#305CDE] flex-shrink-0"></span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ $section['btn_url'] }}" class="inline-flex items-center gap-2 px-6 py-3 theme-primary bg-[#1a1a2e] text-white text-sm font-semibold rounded-xl hover:bg-[#2d2d4e] transition-colors duration-200">
                                {{ $section['btn_text'] }}
                                <x-icons.arrow-right class="w-4 h-4" />
                            </a>
                            
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
