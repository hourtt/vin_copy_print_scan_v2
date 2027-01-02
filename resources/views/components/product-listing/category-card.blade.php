{{--
    Product card for the category pages (printers / toners / ink / papers).

    Extracted from components/products/_grid.blade.php, which used to carry this
    markup inline. The data-* attributes are kept as-is even though no script
    reads them today.

    Mobile (< 640px) compacts padding, type and badges so the card stays
    readable inside a 2-column grid; every `sm:` class restores the original
    value, so tablet and desktop rendering is unchanged.
--}}
@props([
    'product',
    'subLabel' => null,
    'compatValue' => null,
    'badgeCase' => 'uppercase',
])

@php
    $stockStatus = $product->stock_status;
@endphp

<article
    class="product-card group bg-white border border-[#e4e4e7] rounded-2xl overflow-hidden flex flex-col shadow-sm hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300 ease-in-out"
    data-cat="{{ $product->category_id }}" data-brand="{{ $product->brand_id ?? '' }}"
    data-name="{{ strtolower($product?->name ?? '') }}" data-price="{{ $product->price }}">

    {{-- Image --}}
    <div class="relative theme-media aspect-[4/3] bg-[#fafafa] flex items-center justify-center overflow-hidden border-b border-[#e4e4e7]">
        @if ($product->image_url)
            <img src="{{ $product->image_url ?? asset('images/placeholder-product.jpg') }}" alt="{{ $product?->name }}"
                loading="lazy" decoding="async" width="800" height="600"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <span class="text-xs sm:text-sm text-[#000000]">{{ __('storefront.no_image') }}</span>
        @endif

        {{-- Stock badge --}}
        <span
            class="absolute top-2 right-2 max-w-[55%] truncate text-[0.6rem] font-semibold capitalize tracking-wide px-1.5 py-1 rounded-lg sm:top-3 sm:right-3 sm:max-w-none sm:text-[0.65rem] sm:px-2 {{ $badgeCase }} {{ $stockStatus['badgeBg'] }}">
            {{ $stockStatus['label'] }}
        </span>
    </div>

    {{-- Card Body --}}
    <div class="flex flex-col flex-1 p-2.5 gap-1.5 sm:p-5 sm:gap-2">
        <div class="text-[0.65rem] font-bold capitalize tracking-wide text-[#3f3f46] truncate sm:text-xs">
            {{ $subLabel }}
        </div>
        <div class="font-['Kantumruy_Pro',serif] text-[0.8125rem] font-semibold text-[#27272a] leading-snug line-clamp-2 break-words sm:text-lg"
            title="{{ $product?->name }}">
            {{ $product?->name }}
        </div>

        @if (!empty($compatValue))
            <div class="text-[0.65rem] text-[#71717a] line-clamp-1 sm:text-xs">
                {{ __('storefront.fits', ['models' => $compatValue]) }}
            </div>
        @endif

        {{-- Footer: Price + Action --}}
        <div
            class="flex flex-col items-stretch gap-2 mt-auto pt-2.5 border-t border-[#e4e4e7] sm:flex-row sm:items-center sm:justify-between sm:gap-0 sm:pt-3">
            <span class="text-base font-bold text-[#27272a] sm:text-xl">
                ${{ number_format($product->price, 2) }}
            </span>

            @include('components.product-listing.view-detail-button', ['product' => $product, 'size' => 'md'])
        </div>
    </div>
</article>
