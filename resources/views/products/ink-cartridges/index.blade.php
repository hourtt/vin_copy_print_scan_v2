<x-category-layout
    :title="__('storefront.ink_cartridges')"
    :heading="__('storefront.ink_cartridges')"
    :subheading="__('storefront.ink_intro')"
    searchId="ink-search"
    :searchPlaceholder="__('storefront.search_ink_placeholder')"
    :searchAriaLabel="__('storefront.search_ink')"
    :sortOptions="[
        'default' => __('storefront.sort_default'),
        'price_asc' => __('storefront.sort_price_asc'),
        'price_desc' => __('storefront.sort_price_desc'),
        'name-asc' => __('storefront.sort_name_asc'),
    ]"
    :sortLabel="__('storefront.sort_ink')"
    :items="$items"
    :brands="$brands"
    :products="$products"
    :category="$category ?? null"
    :gridConfig="$gridConfig ?? null"
/>
