<x-category-layout
    :title="__('storefront.printers')"
    :heading="__('storefront.printers')"
    :subheading="__('storefront.printers_intro')"
    searchId="printer-search"
    :searchPlaceholder="__('storefront.search_printer_details')"
    :searchAriaLabel="__('storefront.search_printers_aria')"
    :sortOptions="[
        'default' => __('storefront.sort_default'),
        'price_asc' => __('storefront.sort_price_asc'),
        'price_desc' => __('storefront.sort_price_desc'),
        'year-desc' => __('storefront.sort_model_desc'),
        'name-asc' => __('storefront.sort_name_asc'),
        'stock-desc' => __('storefront.sort_stock_desc'),
    ]"
    :sortLabel="__('storefront.sort_printers')"
    :items="$items"
    :brands="$brands"
    :products="$products"
    :category="$category ?? null"
    :gridConfig="$gridConfig ?? null"
/>
{{-- the global variablel is  --}}