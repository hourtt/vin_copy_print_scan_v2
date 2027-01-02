<x-category-layout
    :title="__('storefront.papers')"
    :heading="__('storefront.papers')"
    :subheading="__('storefront.paper_intro')"
    searchId="paper-search"
    :searchPlaceholder="__('storefront.search_paper_name')"
    :searchAriaLabel="__('storefront.search_paper')"
    :sortOptions="[
        'default' => __('storefront.sort_default'),
        'price_asc' => __('storefront.sort_price_asc'),
        'price_desc' => __('storefront.sort_price_desc'),
        'name-asc' => __('storefront.sort_name_asc'),
        'stock-desc' => __('storefront.sort_stock_desc'),
    ]"
    :sortLabel="__('storefront.sort_paper')"
    :items="$items"
    :brands="$brands"
    :products="$products"
    :category="$category ?? null"
    :gridConfig="$gridConfig ?? null"
/>
