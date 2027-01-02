<x-category-layout
    :title="__('storefront.toners')"
    :heading="__('storefront.toners')"
    :subheading="__('storefront.toners_intro')"
    searchId="toner-search"
    :searchPlaceholder="__('storefront.search_toner_models')"
    :searchAriaLabel="__('storefront.search_toners')"
    :sortOptions="[
        'default' => __('storefront.sort_default'),
        'price_asc' => __('storefront.sort_price_asc'),
        'price_desc' => __('storefront.sort_price_desc'),
        'name-asc' => __('storefront.sort_name_asc'),
    ]"
    :sortLabel="__('storefront.sort_toners')"
    :items="$items"
    :brands="$brands"
    :products="$products"
    :category="$category ?? null"
    :gridConfig="$gridConfig ?? null"
/>
