<?php

namespace App\Services\Catalog;

use App\Models\Brand;
use App\Models\Category;
use App\Models\PrinterModel;
use App\Models\Product;
use App\Support\LocalizedColumn;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CatalogService
{
    public function __construct(
        private readonly CacheRepository $cache,
        private readonly ViewFactory $viewFactory,
    ) {}

    /**
     * Capture the catalog's ordered product IDs and original category assignments.
     * Section 0 represents the global feed; filtered feeds have one per category.
     *
     * @param  array<string, mixed>  $filters
     * @return array<int, list<array{int, int}>>
     */
    public function catalogSections(array $filters): array
    {
        $isFiltered = $this->hasActiveFilters($filters);
        $sections = $isFiltered ? array_fill_keys($filters['categories'], []) : [0 => []];
        $entries = $this->catalogQuery($filters)->pluck('products.category_id', 'products.id');

        foreach ($entries as $productId => $categoryId) {
            $sections[$isFiltered ? $categoryId : 0][] = [(int) $productId, (int) $categoryId];
        }

        return $sections;
    }

    /**
     * Read one batch in snapshot order, skipping products that are no longer
     * available in their original section. The first eligible row past this
     * batch becomes the next position, not part of the current batch.
     *
     * @param  array<string, mixed>  $filters
     * @param  list<array{int, int}>  $entries
     * @return array{products: Collection<int, Product>, nextPosition: int|null}
     */
    public function catalogBatch(array $filters, array $entries, int $position, int $perPage): array
    {
        $products = collect();
        $chunkSize = $perPage + 1;
        $total = count($entries);

        while ($position < $total) {
            $chunk = array_slice($entries, $position, $chunkSize);
            $current = $this->catalogQuery($filters)->reorder()->whereKey(array_column($chunk, 0))->get()->keyBy('id');

            foreach ($chunk as [$id, $categoryId]) {
                $product = $current->get($id);
                if ($product && (int) $product->category_id === $categoryId) {
                    if ($products->count() === $perPage) {
                        return ['products' => $products, 'nextPosition' => $position];
                    }
                    $products->push($product);
                }
                $position++;
            }
        }

        return ['products' => $products, 'nextPosition' => null];
    }

    private function catalogQuery(array $filters): Builder
    {
        return Product::with('category')
            ->filter($filters)
            ->orderByDesc('products.id');
    }

    /**
     * Whether the visitor has any filter applied. Sorting alone does not count.
     *
     * @param  array<string, mixed>  $filters
     */
    public function hasActiveFilters(array $filters): bool
    {
        return ! empty($filters['categories'])
            || ($filters['min_price'] ?? null) !== null
            || ($filters['max_price'] ?? null) !== null
            || ($filters['search'] ?? null) !== null
            || ($filters['brand_id'] ?? null) !== null
            || ($filters['printer_model_id'] ?? null) !== null;
    }

    /**
     * Paginate products for a specific category.
     *
     * AJAX requests use simple pagination (skips the COUNT query) since the
     * grid only needs "has next page" semantics, not exact totals.
     *
     * @param  array<string, mixed>  $filters
     */
    public function paginateCategory(
        Category $category,
        array $filters,
        bool $isAjax = false,
        int $perPage = 20
    ): LengthAwarePaginator|\Illuminate\Contracts\Pagination\Paginator {
        $eagerLoad = $isAjax && ! $category->isPaper()
            ? ['brand']
            : ['category', 'brand'];

        $query = Product::with($eagerLoad)
            ->where('category_id', $category->id)
            ->filter($filters);

        if ($isAjax) {
            return $query->simplePaginate($perPage)->withQueryString();
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Per-category product counts for the catalog page.
     *
     * The catalog renders one section per selected category and must tell
     * "this category has no products at all" apart from "this category has
     * products, but none inside the selected price range". An empty section
     * says nothing about the database, so both counts are read from it.
     *
     * `total` is every product in the category; `matches` applies the active
     * filters, via the same scope the catalog filter uses, so the two can never
     * disagree. Two grouped counts are used instead of a conditional aggregate
     * to stay portable across the supported database drivers.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, array{total: int, matches: int}>
     */
    public function categoryProductCounts(array $filters): Collection
    {
        $categoryIds = !empty($filters['categories'])
            ? array_map('intval', (array) $filters['categories'])
            : null;

        $totals = Product::query()
            ->select('category_id')
            ->selectRaw('COUNT(*) as aggregate')
            ->when($categoryIds, fn($q) => $q->whereIn('category_id', $categoryIds))
            ->groupBy('category_id')
            ->pluck('aggregate', 'category_id');

        // Categories are grouped per section here, so the category filter is
        // applied explicitly above and left out of the scope below. The scope
        // also applies the sort, which a grouped count has no use for.
        $matchFilters = $filters;
        unset($matchFilters['categories']);

        $matches = Product::query()
            ->select('category_id')
            ->selectRaw('COUNT(*) as aggregate')
            ->when($categoryIds, fn($q) => $q->whereIn('category_id', $categoryIds))
            ->filter($matchFilters)
            ->reorder()
            ->groupBy('category_id')
            ->pluck('aggregate', 'category_id');

        return $totals->mapWithKeys(fn($total, $categoryId) => [
            (int) $categoryId => [
                'total' => (int) $total,
                'matches' => (int) $matches->get($categoryId, 0),
            ],
        ]);
    }

    /**
     * Human-readable label for the active price range, e.g. "$10,000–$20,000".
     *
     * Returns null when no price range is applied. Used by the catalog's
     * empty-state message so it can name the range the visitor selected.
     *
     * @param  array<string, mixed>  $filters
     */
    public function priceRangeLabel(array $filters): ?string
    {
        $min = isset($filters['min_price']) && is_numeric($filters['min_price'])
            ? (float) $filters['min_price']
            : null;
        $max = isset($filters['max_price']) && is_numeric($filters['max_price'])
            ? (float) $filters['max_price']
            : null;

        if ($min === null && $max === null) {
            return null;
        }

        $format = fn(float $value): string => '$' . number_format($value, $value == floor($value) ? 0 : 2);

        return match (true) {
            $min !== null && $max !== null => "{$format($min)}–{$format($max)}",
            $min !== null => "{$format($min)}+",
            default => __('storefront.price_up_to', ['price' => $format($max)]),
        };
    }

    /**
     * Get all active categories for sidebar filters, cached.
     *
     * Atomic remember() avoids the stampede window of separate get/put calls.
     * Values are scalar arrays to avoid model-serialization pitfalls.
     *
     * @return Collection<int, Category>
     */
    public function sidebarCategories(): Collection
    {
        $ttl = (int) config('catalog.cache.catalog_categories_ttl', 43200);
        $key = LocalizedCatalogCache::key((string) config('catalog.cache.keys.catalog_categories', 'catalog_categories_list'));

        $data = $this->cache->remember($key, $ttl, fn(): array => $this->sidebarCategoriesFresh()
            ->map(fn(Category $c) => ['id' => $c->id, 'name' => $c->getTranslations('name'), 'slug' => $c->slug])
            ->all());

        // Defensive: corrupted payloads (e.g. __PHP_Incomplete_Class) re-query via typed check
        if (!is_array($data)) {
            $this->cache->forget($key);

            return $this->sidebarCategoriesFresh();
        }

        return collect($data)->map(fn (array $item) => (new Category)->forceFill($item));
    }

    /**
     * Query categories without cache (fallback path).
     *
     * @return Collection<int, Category>
     */
    private function sidebarCategoriesFresh(): Collection
    {
        return $this->orderedByName(Category::select('id', 'name', 'slug'))->get();
    }

    /**
     * Get brands that have products in this category, cached.
     *
     * @return Collection<int, Brand>
     */
    public function brandsForCategory(Category $category): Collection
    {
        $ttl = (int) config('catalog.cache.category_brands_ttl', 43200);
        $prefix = (string) config('catalog.cache.keys.category_brands_prefix', 'category_brands_');
        $key = LocalizedCatalogCache::key($prefix.$category->id);

        $data = $this->cache->get($key);

        // category-pills.blade.php needs plain names; reject older translation-map payloads.
        if (! is_array($data) || ($data['version'] ?? null) !== 2) {
            $brands = $this->orderedByName(Brand::whereHas('products', fn ($query) => $query->where('category_id', $category->id)))
                ->get(['id', 'name', 'slug']);

            $data = [
                'version' => 2,
                'brands' => $brands->map(fn (Brand $brand): array => $brand->getAttributes())->all(),
            ];

            $this->cache->put($key, $data, $ttl);

            return $brands;
        }

        return collect($data['brands'])->map(fn (array $item) => (new Brand)->newFromBuilder($item));
    }

    /**
     * Resolve a category by slug or alias.
     */
    public function resolveCategory(string $slug): Category
    {
        return Category::resolveBySlug($slug);
    }

    /**
     * Determine view candidate hierarchy for category rendering.
     *
     * @return array<int, string>
     */
    public function viewCandidates(Category $category, string $categorySlug): array
    {
        return [
            "products.{$category->slug}.index",
            "products.{$categorySlug}.index",
            'products-catalog.index',
        ];
    }

    /**
     * Resolve the first existing view template for a category.
     */
    public function resolveView(Category $category, string $categorySlug): string
    {
        foreach ($this->viewCandidates($category, $categorySlug) as $view) {
            if ($this->viewFactory->exists($view)) {
                return $view;
            }
        }

        return 'products-catalog.index';
    }

    /**
     * Get brands that have printer models in the compatibility directory, cached.
     *
     * @return Collection<int, Brand>
     */
    public function printerBrands(): Collection
    {
        $ttl = (int) config('catalog.cache.catalog_categories_ttl', 43200);
        $key = LocalizedCatalogCache::key('printer_brands_list');

        $data = $this->cache->remember($key, $ttl, fn (): array => [
            'plain_names' => $this->orderedByName(Brand::whereHas('printerModels'))
                ->get(['id', 'name', 'slug'])->map(fn (Brand $brand): array => $brand->getAttributes())->all(),
        ]);

        if (! isset($data['plain_names'])) {
            $this->cache->forget($key);

            return $this->printerBrands();
        }

        return collect($data['plain_names'])->map(fn (array $item) => (new Brand)->newFromBuilder($item));
    }

    /**
     * Get printer models optionally filtered by brand ID and model search query.
     *
     * Result set is capped to keep the directory page bounded; selects are
     * limited to the columns the view/API actually renders.
     *
     * @return Collection<int, PrinterModel>
     */
    public function printerModels(?int $brandId = null, ?string $search = null, int $limit = 500): Collection
    {
        $trimmed = $search !== null ? trim($search) : null;
        $escaped = $trimmed
            ? str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $trimmed)
            : null;

        return PrinterModel::query()
            ->select('id', 'brand_id', 'model_name', 'slug')
            ->with(['brand:id,name,slug'])
            ->withCount('compatibleProducts')
            ->when($brandId, fn ($q) => $q->where('brand_id', $brandId))
            ->when($escaped, fn ($q) => $q->whereLike('model_name', "%{$escaped}%", caseSensitive: false))
            ->orderBy('model_name')
            ->limit($limit)
            ->get();
    }

    /**
     * Get all compatible products (toners, ink cartridges) for a printer model.
     *
     * @return Collection<int, Product>
     */
    public function compatibleProducts(PrinterModel $printerModel, int $limit = 200): Collection
    {
        $relation = $printerModel->compatibleProducts();

        return $relation
            ->select('id', 'category_id', 'brand_id', 'name', 'slug', 'price', 'discount_price', 'stock', 'image')
            ->with(['category:id,name,slug', 'brand:id,name,slug'])
            ->orderBy('category_id')
            ->orderBy('products.name')
            ->orderBy('products.id')
            ->limit($limit)
            ->get();
    }

    private function orderedByName(Builder $query): Builder
    {
        return $query->orderBy($query->getModel() instanceof Brand ? 'name' : LocalizedColumn::expression($query, 'name'))->orderBy('id');
    }
}
