<?php

namespace App\Observers;

use App\Http\Controllers\Api\CategoryController;
use App\Models\Category;
use App\Services\Catalog\LocalizedCatalogCache;
use Illuminate\Support\Facades\Cache;

class CategoryObserver
{
    /**
     * Handle the Category "saved" event (covers create and update).
     */
    public function saved(Category $category): void
    {
        $this->flushCategoryCaches($category);
    }

    /**
     * Handle the Category "deleted" event.
     */
    public function deleted(Category $category): void
    {
        $this->flushCategoryCaches($category);
    }

    /**
     * Flush all category-dependent cached data.
     */
    private function flushCategoryCaches(Category $category): void
    {
        LocalizedCatalogCache::forget(config('catalog.cache.keys.catalog_categories', 'catalog_categories_list'));
        foreach (array_keys(config('app.locales', [])) as $locale) {
            Cache::forget(LocalizedCatalogCache::key(
                config('catalog.cache.keys.homepage_curated', 'homepage_curated_products'),
                $locale,
            ));
        }
        Cache::forget(config('catalog.cache.keys.homepage_curated', 'homepage_curated_products'));
        LocalizedCatalogCache::forget(CategoryController::CACHE_KEY);

        $prefix = (string) config('catalog.cache.keys.category_brands_prefix', 'category_brands_');
        LocalizedCatalogCache::forget("{$prefix}{$category->id}");
    }
}
