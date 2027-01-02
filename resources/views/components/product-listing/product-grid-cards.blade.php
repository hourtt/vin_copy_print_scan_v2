{{--
    Cards for the shared responsive product grid.

    Rendered on its own when a grid is filled in over AJAX, so the surrounding
    container is not duplicated.

    Usage:
        @include('components.product-listing.product-grid-cards', [
            'products' => $products,
            'card'     => 'components.product-card',    // view rendered per product
            'cardData' => ['showBadge' => __('storefront.featured')],  // extra props for that card
        ])
--}}
@props([
    'products',
    'card' => 'components.product-card',
    'cardData' => [],
])

@foreach ($products as $product)
    @include($card, array_merge($cardData, ['product' => $product]))
@endforeach
