<div data-catalog-category="{{ $categoryId }}">
    <h3 class="text-xl font-bold text-[#212529] mb-4">{{ $products->first()->category->name ?? __('storefront.uncategorized') }}</h3>
    @include('components.product-listing.product-grid', [
        'products' => $products,
        'card' => 'components.product-card-catalog',
        'gap' => 'catalog',
        'gridAttributes' => 'data-category-grid',
    ])
</div>
