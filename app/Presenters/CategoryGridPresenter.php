<?php

namespace App\Presenters;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Pagination\Paginator;

class CategoryGridPresenter
{
    /**
     * Build the grid configuration array for components.products._grid.
     *
     * Accepts both paginator contracts: full-page views use
     * LengthAwarePaginator, AJAX responses use simple Paginator.
     *
     * @return array<string, mixed>
     */
    public function present(Paginator $products, Category $category): array
    {
        $defaults = config("catalog.grid_defaults.{$category->type->value}")
            ?? config('catalog.grid_defaults.default', [
                'groupBy' => 'brand_id',
                'headingRelation' => 'brand',
                'headingFallback' => 'Other',
                'subLabelRelation' => 'brand',
                'subLabelFallback' => 'Product',
                'compatKey' => 'compatibility',
                'badgeCase' => 'uppercase',
            ]);

        return [
            'products' => $products,
            ...$defaults,
            'emptyMessage' => __('storefront.no_category_products', ['category' => $category->name]),
        ];
    }
}
