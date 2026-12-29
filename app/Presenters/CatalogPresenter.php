<?php

namespace App\Presenters;

use App\Services\Catalog\CatalogService;
use Illuminate\Contracts\View\Factory as ViewFactory;

class CatalogPresenter
{
    public function __construct(
        private readonly CatalogService $catalog,
        private readonly ViewFactory $views,
    ) {}

    public function index(array $page, array $filters, array $query, array $items): array
    {
        $categoryNextUrls = [];
        foreach ($page['categoryNextPositions'] as $categoryId => $position) {
            $categoryNextUrls[$categoryId] = $this->nextUrl($query, $page['snapshot'], $position, $categoryId, $page['perPage']);
        }

        return [
            'products' => $page['products']?->withPath(route('product-catalog.index')),
            'catalogCategories' => $this->catalog->sidebarCategories(),
            'items' => $items,
            'isFiltered' => $page['isFiltered'],
            'categorySections' => $page['categorySections'],
            'categoryCounts' => $this->catalog->categoryProductCounts($filters),
            'priceRangeLabel' => $this->catalog->priceRangeLabel($filters),
            'catalogNextUrl' => $this->nextUrl($query, $page['snapshot'], $page['nextPosition']),
            'categoryNextUrls' => $categoryNextUrls,
        ];
    }

    public function batch(array $batch, array $query, ?int $categoryId): array
    {
        $products = $batch['products'];
        $next = $batch['nextPosition'];
        $content = $categoryId === null
            ? ['groups' => $products->groupBy('category_id')->map(fn ($products, $categoryId) => [
                'categoryId' => $categoryId,
                'html' => $this->views->make('products-catalog.category-section', compact('products', 'categoryId'))->render(),
            ])->values()]
            : ['html' => $this->views->make('components.product-listing.product-grid-cards', [
                'products' => $products,
                'card' => 'components.product-card-catalog',
            ])->render()];

        return $content + [
            'count' => $products->count(),
            'hasMore' => $next !== null,
            'nextUrl' => $this->nextUrl($query, $query['snapshot'], $next, $categoryId, $batch['perPage']),
        ];
    }

    private function nextUrl(array $query, ?string $snapshot, ?int $position, ?int $categoryId = null, ?int $perPage = null): ?string
    {
        if ($snapshot === null || $position === null) {
            return null;
        }

        unset($query['page'], $query['per_page']);
        $parameters = compact('snapshot', 'position') + $query;

        return $categoryId === null
            ? route('product-catalog.more-all', $parameters)
            : route('product-catalog.more', ['category' => $categoryId, 'per_page' => $perPage] + $parameters);
    }
}
