<?php

namespace Tests\Feature\Catalog;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\Catalog\LocalizedCatalogCache;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CacheInvalidationTest extends TestCase
{
    public function test_product_update_invalidates_caches(): void
    {
        $category = Category::firstOrCreate(['slug' => 'printers'], ['name' => 'Printers']);
        $brand = Brand::firstOrCreate(['slug' => 'epson'], ['name' => 'Epson']);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Epson EcoTank L3250',
            'slug' => 'epson-ecotank-l3250',
            'price' => 219.00,
            'stock' => 10,
        ]);

        // Prime cache keys
        $homepageKey = LocalizedCatalogCache::key('homepage_curated_products');
        $categoryKey = LocalizedCatalogCache::key("category_brands_{$category->id}");
        Cache::put($homepageKey, ['seeded'], 3600);
        Cache::put($categoryKey, ['seeded'], 3600);

        $this->assertTrue(Cache::has($homepageKey));
        $this->assertTrue(Cache::has($categoryKey));

        // Update product
        $product->update(['price' => 199.00]);

        // Assert caches are cleared
        $this->assertFalse(Cache::has($homepageKey));
        $this->assertFalse(Cache::has($categoryKey));
    }

    public function test_category_update_invalidates_category_cache(): void
    {
        $category = Category::firstOrCreate(['slug' => 'paper'], ['name' => 'Paper']);

        $catalogKey = LocalizedCatalogCache::key('catalog_categories_list');
        Cache::put($catalogKey, ['seeded'], 3600);
        $this->assertTrue(Cache::has($catalogKey));

        $category->update(['name' => 'Premium Paper']);

        $this->assertFalse(Cache::has($catalogKey));
    }

    public function test_brand_update_invalidates_brand_and_catalog_caches(): void
    {
        $category = Category::firstOrCreate(['slug' => 'printers'], ['name' => 'Printers']);
        $brand = Brand::firstOrCreate(['slug' => 'canon'], ['name' => 'Canon']);

        Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Canon G2020',
            'slug' => 'canon-g2020',
            'price' => 160.00,
            'stock' => 5,
        ]);

        $categoryKey = LocalizedCatalogCache::key("category_brands_{$category->id}");
        Cache::put($categoryKey, ['seeded'], 3600);
        $this->assertTrue(Cache::has($categoryKey));

        $brand->update(['name' => 'Canon Inc.']);

        $this->assertFalse(Cache::has($categoryKey));
    }
}
