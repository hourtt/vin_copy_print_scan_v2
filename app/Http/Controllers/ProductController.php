<?php

namespace App\Http\Controllers;

use App\Enums\CatalogContinuationFailure;
use App\Http\Requests\CatalogFilterRequest;
use App\Models\Category;
use App\Models\Product;
use App\Presenters\CatalogPresenter;
use App\Presenters\CategoryGridPresenter;
use App\Services\BreadcrumbTrail;
use App\Services\Catalog\CatalogPaginationService;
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
        private readonly CatalogPaginationService $catalogPagination,
        private readonly CatalogPresenter $catalogPresenter,
    ) {}

    public function index(): View
    {
        return view('dashboard', $this->homepageService->getCuratedSections());
    }

    public function catalogIndex(CatalogFilterRequest $request): View
    {
        $items = $this->breadcrumbTrail->resolveForCatalog();
        $filters = $request->filters();
        $query = $request->validated();
        $page = $this->catalogPagination->initialPage($filters, (int) ($query['page'] ?? 1), $this->requestedBatchSize($query));

        return view('products-catalog.index', $this->catalogPresenter->index($page, $filters, $query, $items));
    }

    public function catalogMoreAll(CatalogFilterRequest $request): JsonResponse
    {
        return $this->catalogBatchResponse($request);
    }

    public function catalogMore(CatalogFilterRequest $request, Category $category): JsonResponse
    {
        return $this->catalogBatchResponse($request, $category->id);
    }

    /**
     * Display or filter a single category page (supports full-page and AJAX requests).
     */
    public function categoryIndex(CatalogFilterRequest $request, string $categorySlug): View|JsonResponse
    {
        $isAjax = $request->expectsJson();
        $category = $this->catalogService->resolveCategory($categorySlug);
        $products = $this->catalogService->paginateCategory($category, $request->filters(), $isAjax);
        $gridConfig = $this->gridPresenter->present($products, $category);

        if ($isAjax) {
            return response()->json([
                'html' => view('components.products._grid', $gridConfig)->render(),
                'count' => \count($products->items()),
            ]);
        }

        $items = $this->breadcrumbTrail->resolveForCategory($category->name, url()->current());
        $brands = $this->catalogService->brandsForCategory($category);
        // The catalog index can also be used as a category-page fallback.
        $catalogCategories = $this->catalogService->sidebarCategories();
        $view = $this->catalogService->resolveView($category, $categorySlug);

        return view($view, compact('products', 'brands', 'items', 'category', 'catalogCategories', 'gridConfig'));
    }

    public function breadcrumbBack(Request $request): RedirectResponse
    {
        $url = $this->breadcrumbTrail->backUrl($request->query('from') === 'terminal');

        return redirect($url ?: route('dashboard'));
    }

    public function show(Product $product): View
    {
        $product->loadMissing(['category', 'brand', 'compatibleModels:id,brand_id,model_name,slug']);

        return view('products.show', compact('product'));
    }

    private function catalogBatchResponse(CatalogFilterRequest $request, ?int $categoryId = null): JsonResponse
    {
        $query = $request->validated();
        $batch = $this->catalogPagination->continueFrom(
            $request->filters(),
            $query['snapshot'] ?? null,
            isset($query['position']) ? (int) $query['position'] : null,
            $this->requestedBatchSize($query),
            $categoryId,
        );

        return match ($batch) {
            CatalogContinuationFailure::UnavailableSnapshot => abort(410, 'Refresh the catalog to continue.'),
            CatalogContinuationFailure::InvalidScope => abort(404),
            default => response()->json($this->catalogPresenter->batch($batch, $query, $categoryId)),
        };
    }

    private function requestedBatchSize(array $query): ?int
    {
        return isset($query['per_page']) ? (int) $query['per_page'] : null;
    }
}
