{{-- WHY CHOOSE US --}}
<section
    class="scroll-mt-32 md:scroll-mt-36 relative py-12 sm:py-16 md:py-24 bg-[#1a1a2e] overflow-hidden font-['Kantumruy_Pro',sans-serif]"
    id="why">
    {{-- Decorative blobs (kept as CSS-in-HTML since they are purely decorative) --}}
    <div class="absolute w-96 h-96 rounded-full bg-[#305CDE] opacity-10 -top-24 -left-24 blur-3xl pointer-events-none"
        aria-hidden="true"></div>
    <div class="absolute w-72 h-72 rounded-full bg-[#d85a30] opacity-5 bottom-0 right-0 blur-3xl pointer-events-none"
        aria-hidden="true"></div>
    <div class="relative z-10 max-w-[1200px] mx-auto px-4 sm:px-6 md:px-8 w-full">
        <p class="inline-block text-[#305CDE] text-[clamp(0.875rem,1.1vw,1rem)] font-semibold mb-3 sm:mb-4">
            {{ __('storefront.why_store') }}</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $reasons = [
                    [
                        'num' => '01',
                        'title' => __('storefront.why_expertise'),
                        'desc' =>
                            __('storefront.why_expertise_detail'),
                    ],
                    [
                        'num' => '02',
                        'title' => __('storefront.why_speed'),
                        'desc' =>
                            __('storefront.why_speed_detail'),
                    ],
                    [
                        'num' => '03',
                        'title' => __('storefront.why_quality'),
                        'desc' =>
                            __('storefront.why_quality_detail'),
                    ],
                    [
                        'num' => '04',
                        'title' => __('storefront.why_warranty'),
                        'desc' =>
                            __('storefront.why_warranty_detail'),
                    ],
                    [
                        'num' => '05',
                        'title' => __('storefront.try_before_buy'),
                        'desc' =>
                            __('storefront.why_try_detail'),
                    ],
                    [
                        'num' => '06',
                        'title' => __('storefront.why_price'),
                        'desc' =>
                            __('storefront.why_price_detail'),
                    ],
                ];
            @endphp
            @foreach ($reasons as $reason)
                <div class="group w-full">
                    <div
                        class="text-3xl font-bold text-white/10 font-['Fraunces',serif] mb-4 group-hover:text-[#ffffff] transition-colors duration-300">
                        {{ $reason['num'] }}
                    </div>
                    <h3 class="text-white font-semibold text-[clamp(1.05rem,1.4vw+0.5rem,1.25rem)] leading-[1.6] mb-2">
                        {{ $reason['title'] }}</h3>
                    <p class="text-white/80 text-[clamp(0.875rem,1.05vw,0.95rem)] leading-[1.75]">{{ $reason['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
