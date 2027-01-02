<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.theme-head')
    @include("partials.fonts")
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('storefront.product_catalog') }} | Vin Copy Print Scan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/catalog-load-more.js'])
</head>

{{-- Scope the storefront dark palette to this page. --}}
<body class="site-theme bg-[#f8f9fa] text-[#212529] antialiased min-h-screen flex flex-col">
    @include('layouts.navigation')

    {{-- Top Header & Breadcrumbs --}}
    <div class="max-w-7xl mx-auto w-full px-4 md:px-6 pt-6 pb-2">
        <x-breadcrumb :items="$items" />
        <h1 class="text-3xl font-bold font-sans text-[#212529] mt-2">
            {{ __('storefront.product_catalog') }}
        </h1>
    </div>

    {{-- Main Container: Sidebar Filters & Product Grid --}}
    <div
        class="max-w-7xl mx-auto w-full px-4 md:px-6 my-4 md:my-6 flex flex-col md:flex-row gap-6 md:gap-8 items-start flex-1">
        <!-- Sidebar Filters -->
        <aside class="hidden md:block w-full md:w-[280px] shrink-0 md:sticky md:top-8">
            <h2 class="text-2xl font-bold mb-6 text-[#212529]">{{ __('storefront.filters') }}</h2>

            <form action="{{ route('product-catalog.index') }}" method="GET" id="filter-form">

                <!-- Category Filter -->
                <div class="mb-8">
                    <div
                        class="text-xs font-semibold uppercase tracking-wider text-[#6c757d] p-2 mb-4 rounded bg-white/50">
                        {{ __('storefront.category') }}</div>
                    <ul class="flex flex-col gap-3 m-0 p-0 list-none">
                        @foreach ($catalogCategories as $category)
                            <li>
                                <label class="flex items-center gap-3 cursor-pointer text-sm text-[#212529]">
                                    <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                        {{ is_array(request('categories')) && in_array($category->id, request('categories')) ? 'checked' : '' }}
                                        onchange="document.getElementById('filter-form').submit();"
                                        class="w-4 h-4 border border-[#dee2e6] rounded text-[#0056b3] cursor-pointer focus:ring-[#0056b3]">
                                    {{ $category->name }}
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Price Range Filter -->
                <div class="mb-8">
                    <div
                        class="text-xs font-semibold uppercase tracking-wider text-[#6c757d] p-2 mb-4 rounded bg-white/50">
                        {{ __('storefront.price_range') }}</div>
                    <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                        <div class="relative flex-1">
                            <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[#6c757d] text-sm">$</span>
                            <input type="number" name="min_price" placeholder="{{ __('storefront.min') }}" value="{{ request('min_price') }}"
                                min="10" step="10"
                                class="w-full pl-6 pr-2 py-2 border border-[#dee2e6] rounded text-sm focus:border-[#0056b3] focus:ring-1 focus:ring-[#0056b3] outline-none transition-colors">
                        </div>
                        <span class="text-[#6c757d] font-medium">-</span>
                        <div class="relative flex-1">
                            <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[#6c757d] text-sm">$</span>
                            <input type="number" name="max_price" placeholder="{{ __('storefront.max') }}" value="{{ request('max_price') }}"
                                min="10" step="10"
                                class="w-full pl-6 pr-2 py-2 border border-[#dee2e6] rounded text-sm focus:border-[#0056b3] focus:ring-1 focus:ring-[#0056b3] outline-none transition-colors">
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full mt-4 py-2 px-4 bg-[#dee2e6]/50 hover:bg-[#dee2e6] border border-[#dee2e6] rounded text-sm font-medium transition-colors cursor-pointer text-[#212529]">
                        {{ __('storefront.apply_price') }}
                    </button>
                </div>

                <!-- Hidden sort field to keep sort state when filtering -->
                @if (request()->has('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
            </form>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 min-w-0 w-full">
            @php
                // Defaults keep this view usable as the category-page fallback,
                // where the controller passes neither the filter flag nor counts.
                $isFiltered = $isFiltered ?? false;
                $categorySections = $categorySections ?? collect();
                $categoryCounts = $categoryCounts ?? collect();
                $priceRangeLabel = $priceRangeLabel ?? null;
            @endphp

            <!-- Top Bar -->
            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-4 border-b border-[#dee2e6]">
                <div class="text-sm text-[#6c757d]">
                    @if ($isFiltered)
                        @php $matchTotal = $categoryCounts->sum('matches'); @endphp
                        {{ trans_choice('storefront.products_found', $matchTotal) }}
                    @else
                        @php
                            [$beforeLast, $afterLast] = explode(':last', __('storefront.catalog_range', [
                                'first' => $products->firstItem() ?? 0,
                                'total' => $products->total(),
                            ]), 2);
                        @endphp
                        {{ $beforeLast }}<span data-catalog-last-item>{{ $products->lastItem() ?? 0 }}</span>{{ $afterLast }}
                    @endif
                </div>

                <x-sort-dropdown id="catalog-sort-select" :options="[
        'recommended' => __('storefront.recommended'),
        'newest' => __('storefront.newest'),
        'price_asc' => __('storefront.sort_price_asc'),
        'price_desc' => __('storefront.sort_price_desc'),
    ]" :selected="request('sort', 'recommended')"
                    :label="__('storefront.sort_catalog')" formId="filter-form" />
            </div>

            <!-- Product Grid Grouped by Category -->
            <div class="space-y-8" data-catalog-groups>
                @php
                    $selectedCategoryIds = collect((array) request('categories', []))
                        ->map(fn($id) => (int) $id);

                    // Selected categories always get a section, even when empty,
                    // so they can show their empty state. With another filter
                    // active and no category selected, only categories that have
                    // matches are rendered.
                    $sectionCategoryIds = $selectedCategoryIds->isNotEmpty()
                        ? $selectedCategoryIds
                        : $categorySections->keys();
                @endphp

                @if ($sectionCategoryIds->isNotEmpty())
                    @foreach ($catalogCategories->whereIn('id', $sectionCategoryIds) as $category)
                        @php
                            // Counts come from the database, not from the loaded
                            // results, so a category is only called empty when it
                            // truly has no products.
                            $counts = $categoryCounts->get($category->id, ['total' => 0, 'matches' => 0]);
                            $section = $categorySections->get($category->id);
                        @endphp
                        <div data-category-section>
                            <h3 class="text-xl font-bold text-[#212529] mb-4">{{ $category->name }}</h3>

                            @if ($section && $section['products']->isNotEmpty())
                                @include('components.product-listing.product-grid', [
                                    'products' => $section['products'],
                                    'card' => 'components.product-card-catalog',
                                    'gap' => 'catalog',
                                    'gridAttributes' => 'data-category-grid',
                                ])

                                @if ($section['hasMore'])
                                    <div class="mt-6 text-center">
                                        <button type="button"
                                            data-label="{{ __('storefront.load_more') }}" data-loading-label="{{ __('storefront.loading') }}" data-load-more="{{ $categoryNextUrls[$category->id] }}"
                                            class="px-6 py-2.5 bg-white hover:bg-[#f8f9fa] border border-[#dee2e6] rounded-lg text-sm font-medium text-[#212529] transition-colors cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                                            {{ __('storefront.load_more') }}
                                        </button>
                                    </div>
                                @endif
                            @elseif ($counts['total'] === 0)
                                <div class="text-center text-[#6c757d] {{ $sectionCategoryIds->count() === 1 ? 'px-8 pt-[10vh] pb-8' : 'p-8' }}">
                                    {{ __('storefront.empty_category') }}
                                </div>
                            @elseif ($priceRangeLabel !== null && $counts['matches'] === 0)
                                <div class="text-center text-[#6c757d] {{ $sectionCategoryIds->count() === 1 ? 'px-8 pt-[10vh] pb-8' : 'p-8' }}">
                                    {{ __('storefront.no_price_matches', ['range' => $priceRangeLabel]) }}
                                </div>
                            @else
                                <div class="text-center text-[#6c757d] {{ $sectionCategoryIds->count() === 1 ? 'px-8 pt-[10vh] pb-8' : 'p-8' }}">
                                    {{ __('storefront.no_matching_products') }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                @elseif ($products && $products->isNotEmpty())
                    @foreach ($products->getCollection()->groupBy('category_id') as $categoryId => $groupedProducts)
                        @include('products-catalog.category-section', ['products' => $groupedProducts, 'categoryId' => $categoryId])
                    @endforeach
                @else
                    <div class="text-center p-12 text-[#6c757d] bg-white rounded-xl border border-[#dee2e6]">
                        {{ __('storefront.no_matching_products') }}
                    </div>
                @endif
            </div>
        </main>
    </div>

    <!-- PAGINATION -->
    @if ($catalogNextUrl ?? null)
        <div class="w-full flex items-center justify-center my-8 px-4">
            <button type="button" data-label="{{ __('storefront.load_more') }}" data-loading-label="{{ __('storefront.loading') }}" data-load-more="{{ $catalogNextUrl }}" data-catalog-load-more
                class="px-6 py-2.5 bg-white hover:bg-gray-100 border border-gray-300 rounded-lg text-sm font-medium disabled:opacity-50">
                {{ __('storefront.load_more') }}
            </button>
        </div>
    @elseif (! isset($categoryNextUrls) && ! $isFiltered && $products)
        <div class="w-full flex items-center justify-center my-8 px-4">
            <x-pagination :paginator="$products" />
        </div>
    @endif

    <div class="md:hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-40">
        @include('components.mobile.mobile-filter-button')
    </div>

    <!-- Mobile Filter Bottom Sheet Overlay -->
    @include('components.mobile.mobile-filter-overlay')

    <!-- Mobile Filter Bottom Sheet -->
    @include('components.mobile.mobile-filter-sheet', ['categories' => $catalogCategories])

    @include('layouts.footer')
</body>

</html>
