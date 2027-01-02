@props(['product', 'showBadge' => null, 'isCarouselCard' => false])

@php
    $stock = $product->stock_status;
    $isOnSale = $product->is_on_sale;
    $effectivePrice = $product->effective_price;
@endphp

<article {{ $attributes->merge(['class' => 'bg-white border border-[#e4e4e7] rounded-2xl overflow-hidden flex flex-col shadow-sm hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300 ease-in-out']) }}
    {{ $isCarouselCard ? 'data-carousel-card' : '' }}>
    
    {{-- Image --}}
    <div class="relative theme-media aspect-[4/3] bg-[#fafafa] flex items-center justify-center overflow-hidden border-b border-[#e4e4e7]">
        @if ($product->image_url)
            <img src="{{ $product->image_url ?? asset('images/placeholder-product.jpg')}}" alt="{{ $product?->name }}"
                loading="lazy" decoding="async" width="800" height="600"
                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
        @else
            <span class="text-xs sm:text-sm text-[#000000]">{{ __('storefront.no_image') }}</span>
        @endif

        {{-- Stock badge --}}
        <span class="absolute top-2 right-2 max-w-[48%] truncate text-[0.6rem] font-semibold capitalize tracking-wide px-1.5 py-1 rounded-lg whitespace-nowrap sm:top-3 sm:right-3 sm:max-w-none sm:text-[0.65rem] sm:px-2 {{ $stock['badgeBg'] ?? 'bg-gray-100 text-gray-800' }}">
            {{ $stock['label'] }}
        </span>

        @if ($showBadge)
             <span class="absolute top-2 left-2 max-w-[45%] truncate text-[0.6rem] font-semibold capitalize tracking-wide px-1.5 py-1 rounded-lg bg-blue-100 text-blue-900 sm:top-3 sm:left-3 sm:max-w-none sm:text-[0.70rem] sm:px-2">
                {{ $showBadge }}
            </span>
        @endif

        @if ($isOnSale)
            <span class="absolute {{ $showBadge ? 'bottom-2 sm:bottom-3' : 'top-2 sm:top-3' }} left-2 text-[0.6rem] font-bold uppercase tracking-wide px-1.5 py-1 rounded-lg bg-red-600 text-white sm:left-3 sm:text-[0.65rem] sm:px-2">
                {{ __('storefront.sale') }}
            </span>
        @endif
    </div>

    {{-- Card Body --}}
    <div class="flex flex-col flex-1 p-2.5 gap-1.5 sm:p-5 sm:gap-2">
        <div class="text-[0.65rem] font-bold capitalize tracking-wide text-[#3f3f46] truncate sm:text-xs">
            {{ $product?->brand?->name ?? ($product?->category?->name ?? __('storefront.product')) }}
        </div>
        <div class="font-['Kantumruy_Pro',serif] text-[0.8125rem] font-semibold text-[#27272a] leading-snug line-clamp-2 break-words sm:text-lg"
            title="{{ $product?->name }}">
            {{ $product?->name }}
        </div>

        {{-- Footer: Price + Action --}}
        <div class="flex flex-col items-stretch gap-2 mt-auto pt-2.5 border-t border-[#e4e4e7] sm:flex-row sm:items-center sm:justify-between sm:gap-0 sm:pt-3">
            <div class="min-w-0">
                <span class="text-base font-bold text-[#27272a] sm:text-xl">${{ number_format($effectivePrice, 2) }}</span>
                @if ($isOnSale)
                    <span class="text-xs text-[#a1a1aa] line-through ml-1 sm:text-sm">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>

            @include('components.product-listing.view-detail-button', ['product' => $product, 'size' => 'md'])
        </div>
    </div>
</article>
