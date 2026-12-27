<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Category;
use App\Models\Product;
use App\Presenters\CategoryGridPresenter;
use App\Services\BreadcrumbTrail;
use App\Services\Catalog\CatalogService;
use App\Services\Catalog\HomepageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly HomepageService $homepageService,
        private readonly CatalogService $catalogService,
        private readonly CategoryGridPresenter $gridPresenter,
        private readonly BreadcrumbTrail $breadcrumbTrail,
    ) {}

    /**
     * Display the homepage with curated product sections.
     */
    public function index(): View
    {
        $curated = $this->homepageService->getCuratedSections();

        return view('dashboard', $curated);
    }

    /**
     * Display the filterable, sortable product catalog.
     */
    public function catalogIndex(CatalogFilterRequest $request): View
    {
        $items = $this->breadcrumbTrail->resolveForCatalog();
        $filters = $request->filters();

        // products-catalog/index.blade.php uses this list for filter checkboxes and category sections.
        $catalogCategories = $this->catalogService->sidebarCategories();

        // With filters applied each category renders its own capped section, so
        // a category's products are never split across pages. The unfiltered
        // catalog keeps its paginated view.
        $isFiltered = $this->catalogService->hasActiveFilters($filters);
        $validated = $request->validated();
        $perPage = $this->filteredBatchSize($validated);
        $products = $isFiltered ? null : $this->catalogService->paginateCatalog($filters, $this->globalBatchSize());
        $catalogNextUrl = $products?->hasMorePages()
            ? $this->catalogNextUrl($validated, $products->currentPage() + 1)
            : null;
        $categoryNextUrls = [];

        // Per-category totals and filter matches, so each category section can
        // distinguish "empty category" from "nothing in this price range".
        $categoryCounts = $this->catalogService->categoryProductCounts($filters);
        $priceRangeLabel = $this->catalogService->priceRangeLabel($filters);

        $categorySections = $isFiltered
            ? $this->catalogService->firstCategoryPages(
                $filters,
                $this->sectionCategoryIds($filters),
                $perPage,
                $filters['categories']
            )
            : collect();

        foreach ($categorySections as $categoryId => $section) {
            if ($section['hasMore']) {
                $categoryNextUrls[$categoryId] = $this->catalogNextUrl($validated, 2, $categoryId, $perPage);
            }
        }

        return view('products-catalog.index', compact(
            'products',
            'catalogCategories',
            'items',
            'isFiltered',
            'categorySections',
            'categoryCounts',
            'priceRangeLabel',
            'catalogNextUrl',
            'categoryNextUrls'
        ));
    }

    public function catalogMoreAll(CatalogFilterRequest $request): JsonResponse
    {
        $filters = $request->filters();
        abort_if($this->catalogService->hasActiveFilters($filters), 404);

        $validated = $request->validated();
        $page = (int) ($validated['page'] ?? 1);
        $batch = $this->catalogService->catalogBatch($filters, $page, $this->globalBatchSize());
        $groups = $batch->getCollection()->groupBy('category_id')->map(
            fn ($products, $categoryId) => [
                'categoryId' => $categoryId,
                'html' => view('products-catalog.category-section', compact('products', 'categoryId'))->render(),
            ]
        )->values();

        return response()->json([
            'groups' => $groups,
            'count' => $batch->count(),
            'hasMore' => $batch->hasMorePages(),
            'nextUrl' => $batch->hasMorePages() ? $this->catalogNextUrl($validated, $page + 1) : null,
        ]);
    }

    private function globalBatchSize(): int
    {
        return max(1, (int) config('catalog.paging.global_per_page', 50));
    }

    private function filteredBatchSize(array $validated): int
    {
        return min(
            (int) config('catalog.paging.max_per_page', 48),
            max(1, (int) ($validated['per_page'] ?? config('catalog.paging.per_page', 24)))
        );
    }

    private function catalogNextUrl(array $validated, int $page, ?int $categoryId = null, ?int $perPage = null): string
    {
        unset($validated['page'], $validated['per_page']);
        $parameters = ['page' => $page] + $validated;

        return $categoryId === null
            ? route('product-catalog.more-all', $parameters)
            : route('product-catalog.more', ['category' => $categoryId, 'per_page' => $perPage] + $parameters);
    }

    /**
     * Fetch the next page of one category section on the filtered catalog.
     */
    public function catalogMore(CatalogFilterRequest $request, Category $category): JsonResponse
    {
        $filters = $request->filters();
        $validated = $request->validated();
        $page = (int) ($validated['page'] ?? 1);
        $perPage = $this->filteredBatchSize($validated);

        // Only the categories the catalog renders for these filters can be
        // paged, so a hand-made URL cannot page an unselected category.
        if (! \in_array($category->id, $this->sectionCategoryIds($filters), true)) {
            abort(404);
        }

        $result = $this->catalogService->catalogCategoryPage(
            $filters,
            $category->id,
            $page,
            $perPage,
            $filters['categories']
        );

        return response()->json([
            // Cards only: the section's grid container already exists on the page.
            'html' => view('components.product-listing.product-grid-cards', [
                'products' => $result['products'],
                'card' => 'components.product-card-catalog',
            ])->render(),
            'count' => $result['products']->count(),
            'hasMore' => $result['hasMore'],
            'nextUrl' => $result['hasMore'] ? $this->catalogNextUrl($validated, $page + 1, $category->id, $perPage) : null,
        ]);
    }

    /**
     * Categories the filtered catalog renders a section for.
     *
     * Selected categories always get a section, even when empty, so they can
     * show their empty state. When no category was selected, only categories
     * with matches are rendered.
     *
     * @param  array<string, mixed>  $filters
     * @return array<int, int>
     */
    private function sectionCategoryIds(array $filters): array
    {
        return $filters['categories'] !== []
            ? $filters['categories']
            : $this->catalogService->matchingCategoryIds($filters);
    }

    /**
     * Display or filter a single category page (supports full-page and AJAX requests).
     */
    public function categoryIndex(CatalogFilterRequest $request, string $categorySlug): View|JsonResponse
    {
        $isAjax = $request->expectsJson();
        $category = $this->catalogService->resolveCategory($categorySlug);
        $products = $this->catalogService->paginateCategory($category, $request->filters(), $isAjax);

        if ($isAjax) {
            $gridConfig = $this->gridPresenter->present($products, $category);

            return response()->json([
                'html' => view('components.products._grid', $gridConfig)->render(),
                // Simple paginator has no total; report items on this page.
                'count' => \count($products->items())
            ]);
        }

        $items = $this->breadcrumbTrail->resolveForCategory($category->name, url()->current());
        $brands = $this->catalogService->brandsForCategory($category);
        // products-catalog/index.blade.php needs this list when used as the fallback view.
        $catalogCategories = $this->catalogService->sidebarCategories();
        $gridConfig = $this->gridPresenter->present($products, $category);
        $view = $this->catalogService->resolveView($category, $categorySlug);

        return view($view, compact('products', 'brands', 'items', 'category', 'catalogCategories', 'gridConfig'));
    }

    /**
     * Navigate backwards along the breadcrumb trail.
     */
    public function breadcrumbBack(Request $request): RedirectResponse
    {
        if ($request->query('from') === 'terminal') {
            $top = $this->breadcrumbTrail->top();

            return redirect(! empty($top['url']) ? $top['url'] : route('dashboard'));
        }

        $this->breadcrumbTrail->pop();
        $newTop = $this->breadcrumbTrail->top();

        return redirect(! empty($newTop['url']) ? $newTop['url'] : route('dashboard'));
    }

    /**
     * Display the product detail page.
     */
    public function show(Product $product): View
    {
        $product->loadMissing(['category', 'brand', 'compatibleModels:id,brand_id,model_name,slug']);

        return view('products.show', compact('product'));
    }
}
