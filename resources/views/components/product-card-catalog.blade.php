@props(['product'])

@php
    $stock = $product->stock_status;
    $isOnSale = $product->is_on_sale;
    $effectivePrice = $product->effective_price;
@endphp

<article
    class="group relative flex flex-col h-full bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 ease-in-out p-2.5 sm:p-3.5 border border-[#dee2e6]/60">

    <!-- Image Container -->
    <div
        class="relative w-full theme-media aspect-[4/3] bg-slate-50 rounded-lg overflow-hidden flex items-center justify-center mb-2 sm:mb-3">
        <!-- Stock Badge -->
        <span class="absolute top-1.5 left-1.5 max-w-[55%] truncate text-[9px] font-bold px-1.5 py-0.5 rounded-md z-10 whitespace-nowrap sm:top-2 sm:left-2 sm:max-w-none sm:text-[10px] sm:px-2 {{ $stock['badgeBg'] ?? 'bg-gray-100 text-gray-800' }}">
            {{ $stock['label'] ?? __('storefront.stock_available') }}
        </span>

        @if ($isOnSale)
            <span class="absolute top-1.5 right-1.5 text-[9px] font-bold uppercase px-1.5 py-0.5 rounded-md z-10 bg-red-600 text-white sm:top-2 sm:right-2 sm:text-[10px] sm:px-2">
                {{ __('storefront.sale') }}
            </span>
        @endif
        @if ($product?->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product?->name }}"
                loading="lazy" decoding="async" width="800" height="600"
                class="w-full h-full object-contain p-2 sm:p-3 group-hover:scale-105 transition-transform duration-500">
        @else
            <span class="text-slate-400 text-[10px] font-medium uppercase tracking-wider sm:text-xs">
                {{ __('storefront.no_image') }}
            </span>
        @endif
    </div>

    <!-- Card Body -->
    <div class="flex flex-col flex-1">
        <span class="text-[10px] font-semibold text-blue-600 capitalize tracking-wider mb-1 truncate sm:text-[11px]">
            {{ $product?->category?->name ?? __('storefront.category') }}
        </span>
        <h3 class="text-[13px] font-medium text-slate-900 leading-snug mb-2 line-clamp-2 break-words sm:text-sm sm:mb-3" title="{{ $product?->name }}">
            {{ $product?->name }}
        </h3>

        <div class="mt-auto flex flex-col items-stretch gap-1.5 pt-2 border-t border-slate-100 sm:flex-row sm:items-center sm:justify-between sm:gap-2">
            <div class="min-w-0">
                <span class="text-sm font-bold text-slate-900 whitespace-nowrap sm:text-base">
                    ${{ number_format($effectivePrice, 2) }}
                </span>
                @if ($isOnSale)
                    <span class="block text-[11px] text-slate-400 line-through whitespace-nowrap sm:text-xs">
                        ${{ number_format($product->price, 2) }}
                    </span>
                @endif
            </div>

            @include('components.product-listing.view-detail-button', ['product' => $product, 'size' => 'sm'])
        </div>
    </div>
</article>
