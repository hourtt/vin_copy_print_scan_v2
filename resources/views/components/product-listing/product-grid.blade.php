{{--
    Shared responsive product grid.

    Phones (< 640px) render 2 columns with a tighter gap. From `sm` up the
    column counts and gaps are exactly what the individual pages already used,
    so tablet and desktop layouts are unchanged.

    Usage:
        @include('components.product-listing.product-grid', [
            'products' => $products,
            'card'     => 'components.product-card',    // view rendered per product
            'cardData' => ['showBadge' => __('storefront.featured')],  // extra props for that card
            'gap'      => 'default',                    // 'default' | 'catalog'
            'gridAttributes' => 'data-category-grid',   // extra attributes on the container
        ])
--}}
@props([
    'products',
    'card' => 'components.product-card',
    'cardData' => [],
    'gap' => 'default',
    'gridAttributes' => null,
])

@php
    $gapClasses = $gap === 'catalog' ? 'sm:gap-5' : 'sm:gap-5 lg:gap-6';
@endphp

<div class="grid grid-cols-2 gap-3 lg:grid-cols-3 xl:grid-cols-4 {{ $gapClasses }}" {!! $gridAttributes !!}>
    @include('components.product-listing.product-grid-cards', [
        'products' => $products,
        'card' => $card,
        'cardData' => $cardData,
    ])
</div>
