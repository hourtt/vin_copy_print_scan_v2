{{--
    Shared "View Detail" action used by every product card.

    Reused via @include from:
      - components/product-card.blade.php                  (size: md)
      - components/product-listing/category-card.blade.php (size: md)
      - components/product-card-catalog.blade.php          (size: sm)

    On phones the button spans the card width so it stays a comfortable tap
    target inside a 2-column grid; from `sm` up it returns to its inline size.
--}}
@props(['product', 'size' => 'md'])

@php
    $sizeClasses = $size === 'sm'
        ? 'px-3 py-2 text-xs'
        : 'px-3.5 py-2 text-xs sm:text-sm';
@endphp

<a href="{{ route('products.show', $product) }}"
    class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap shrink-0 w-full sm:w-auto min-h-[36px] rounded-lg font-semibold transition-all duration-200 theme-primary bg-[#2563EB] text-white hover:brightness-95 active:scale-95 {{ $sizeClasses }}">
    {{ __('storefront.view_detail') }}
</a>
