<section class="scroll-mt-32 md:scroll-mt-36 py-12 sm:py-16 md:py-20 bg-[#f8f9fa] font-['Kantumruy_Pro',sans-serif]"
    id="faq">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 md:px-8 w-full">
        <p class="inline-block text-[#305CDE] text-[clamp(0.875rem,1.1vw,1rem)] font-semibold mb-3 sm:mb-4">
            {{ __('storefront.faq') }}</p>
        <h2
            class="font-sans text-[clamp(1.5rem,3vw+0.5rem,2.75rem)] text-[#1a1a2e] tracking-normal leading-[1.65] mb-10 sm:mb-14">
            <span class="block pb-1 sm:pb-2">{{ __('storefront.faq_heading') }}</span>
            <span class="block">{{ __('storefront.faq_heading_end') }}</span>
        </h2>
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-10 items-start">
            {{-- FAQ list --}}
            <div class="flex flex-col divide-y divide-[#e8ede9] w-full" role="list">
                @php
                    $faqs = [
                        [
                            'q' => __('storefront.faq_appointment_q'),
                            'a' => __('storefront.faq_appointment_a'),
                        ],
                        [
                            'q' => __('storefront.faq_test_q'),
                            'a' =>
                                __('storefront.faq_test_a'),
                        ],
                        [
                            'q' => __('storefront.faq_speed_q'),
                            'a' =>
                                __('storefront.faq_speed_a'),
                        ],
                        [
                            'q' => __('storefront.faq_sizes_q'),
                            'a' =>
                                __('storefront.faq_sizes_a'),
                        ],
                        [
                            'q' =>
                                __('storefront.faq_older_q'),
                            'a' =>
                                __('storefront.faq_older_a'),
                        ],
                        [
                            'q' => __('storefront.faq_oem_q'),
                            'a' =>
                                __('storefront.faq_oem_a'),
                        ],
                        [
                            'q' => __('storefront.faq_discount_q'),
                            'a' =>
                                __('storefront.faq_discount_a'),
                        ],
                    ];
                @endphp
                @foreach ($faqs as $faq)
                    <div class="faq-item py-5 border-b border-[#e8ede9] last:border-0" role="listitem"
                        x-data="{ open: false }">
                        <button
                            class="faq-q w-full flex items-center justify-between gap-4 text-left text-[#1a1a2e] text-[clamp(0.9rem,1.1vw,1.05rem)] font-medium leading-[1.65] hover:text-[#305CDE] transition-colors duration-200"
                            @click="open = !open" :aria-expanded="open.toString()">
                            <span>{{ $faq['q'] }}</span>
                            <svg class="w-5 h-5 flex-shrink-0 text-[#305CDE] transition-transform duration-300"
                                :class="open ? 'rotate-45' : ''" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                        <div class="grid transition-all duration-300 ease-in-out"
                            :class="open ? 'grid-rows-[1fr] opacity-100 mt-3' : 'grid-rows-[0fr] opacity-0 mt-0'">
                            <div class="faq-a text-[clamp(0.875rem,1.05vw,0.95rem)] text-[#1a1a2e]/70 leading-[1.75] overflow-hidden py-1"
                                role="region">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            {{-- Contact card --}}
            <div class="bg-white rounded-2xl border border-[#e8ede9] p-6 sm:p-8 sticky top-24 w-full">
                <h3 class="font-sans text-[clamp(1.1rem,1.5vw,1.3rem)] text-[#1a1a2e] font-bold leading-[1.6] mb-3">
                    {{ __('storefront.faq_more') }}</h3>
                <p class="text-[clamp(0.85rem,1vw,0.925rem)] text-[#1a1a2e]/70 leading-[1.75] mb-6">
                    {{ __('storefront.faq_help') }}</p>
                @php
                    $contacts = [
                        [
                            'url' => 'tel:+855 15 693 334',
                            'icon' =>
                                '<path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />',
                            'title' => '+855 15 693 334',
                            'subtitle' => __('storefront.faq_contact_hours'),
                        ],
                        [
                            'url' => 'mailto:vincopy168@gmail.com',
                            'icon' =>
                                '<path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />',
                            'title' => 'vincopy168@gmail.com',
                            'subtitle' => __('storefront.faq_response_time'),
                        ],
                        [
                            'url' => '#visit',
                            'icon' =>
                                '<path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />',
                            'title' => __('storefront.visit_showroom'),
                            'subtitle' => __('storefront.city_address'),
                        ],
                    ];
                @endphp
                <div class="flex flex-col gap-4">
                    @foreach ($contacts as $contact)
                        <a href="{{ $contact['url'] }}"
                            class="flex items-center gap-3 p-3 rounded-xl border border-[#e8ede9] hover:border-[#305CDE] hover:bg-[#f0faf4] transition-all duration-200">
                            <svg class="w-5 h-5 flex-shrink-0 stroke-[#305CDE] stroke-[1.8]"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true">
                                {{-- Strip everything except <path> elements from the icon markup --}}
                                {!! preg_replace('/<(?!\/?path\b)[^>]*>/i', '', $contact['icon']) !!}
                            </svg>
                            <div>
                                <span class="block text-sm font-semibold text-[#1a1a2e]">{{ $contact['title'] }}</span>
                                <small class="text-xs text-[#1a1a2e]/50">{{ $contact['subtitle'] }}</small>
                            </div>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('login') }}"
                    class="mt-6 w-full inline-flex items-center justify-center px-6 py-3 bg-[#1a1a2e] text-white text-sm font-semibold rounded-xl hover:bg-[#2d2d4e] transition-colors duration-200">
                    {{ __('storefront.create_account') }}
                </a>
            </div>
        </div>
    </div>
</section>
