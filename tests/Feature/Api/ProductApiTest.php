<?php

namespace Tests\Feature\Api;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    private Category $category;

    private Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::firstOrCreate(
            ['slug' => 'toners'],
            ['name' => 'Toners', 'sort_order' => 1]
        );

        $this->brand = Brand::firstOrCreate(
            ['slug' => 'hp'],
            ['name' => 'HP']
        );
    }

    public function test_api_products_index_returns_paginated_collection(): void
    {
        Product::create([
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'HP LaserJet Toner 12A',
            'slug' => 'hp-laserjet-toner-12a',
            'price' => 75.00,
            'stock' => 20,
        ]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'slug', 'price', 'stock', 'category_id', 'brand_id'],
            ],
            'links',
            'meta',
        ]);
        $this->assertNotEmpty($response->json('data'));
    }

    public function test_api_products_filtering_and_sorting(): void
    {
        $canon = Brand::firstOrCreate(['slug' => 'canon-api'], ['name' => 'Canon']);

        Product::create([
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'HP High Yield Black',
            'slug' => 'hp-high-yield-black',
            'price' => 100.00,
            'stock' => 15,
        ]);

        Product::create([
            'category_id' => $this->category->id,
            'brand_id' => $canon->id,
            'name' => 'Canon Standard Black',
            'slug' => 'canon-standard-black',
            'price' => 50.00,
            'stock' => 5,
        ]);

        // Filter by brand
        $response = $this->getJson("/api/products?brand_id={$this->brand->id}");
        $response->assertStatus(200);
        $names = collect($response->json('data'))->pluck('name');
        $this->assertTrue($names->contains('HP High Yield Black'));
        $this->assertFalse($names->contains('Canon Standard Black'));

        // Filter by search
        $searchResponse = $this->getJson('/api/products?search=Canon');
        $searchResponse->assertStatus(200);
        $searchNames = collect($searchResponse->json('data'))->pluck('name');
        $this->assertTrue($searchNames->contains('Canon Standard Black'));
        $this->assertFalse($searchNames->contains('HP High Yield Black'));

        // Sorting by price-asc
        $sortResponse = $this->getJson('/api/products?sort=price-asc');
        $sortResponse->assertStatus(200);
        $prices = collect($sortResponse->json('data'))->pluck('price')->values();
        $sortedPrices = $prices->sort()->values();
        $this->assertEquals($sortedPrices->toArray(), $prices->toArray());
    }

    public function test_api_category_alias_routes(): void
    {
        Product::create([
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'HP Toner Direct',
            'slug' => 'hp-toner-direct',
            'price' => 60.00,
            'stock' => 12,
        ]);

        $response = $this->getJson('/api/toners');
        $response->assertStatus(200);
        $this->assertNotEmpty($response->json('data'));
    }

    // ProductListResource keeps shared names while localizing the nested category.
    public function test_catalog_api_search_returns_english_product_and_brand_names_in_each_locale(): void
    {
        $this->category->setTranslations('name', ['en' => 'Toners', 'km' => 'ប្រអប់ទឹកថ្នាំ', 'zh_CN' => '墨粉盒'])->save();
        Product::factory()->create([
            'category_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'name' => 'HP LaserJet 12A',
        ]);

        foreach (['en' => 'Toners', 'km' => 'ប្រអប់ទឹកថ្នាំ', 'zh_CN' => '墨粉盒'] as $locale => $category) {
            $this->getJson('/api/products?search=LaserJet&locale='.$locale)
                ->assertOk()
                ->assertJsonPath('data.0.name', 'HP LaserJet 12A')
                ->assertJsonPath('data.0.brand.name', 'HP')
                ->assertJsonPath('data.0.category.name', $category);
        }
    }

    public function test_api_products_index_returns_null_brand_when_brand_is_missing(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'brand_id' => null,
            'name' => 'Unbranded paper',
            'slug' => 'unbranded-paper',
            'price' => 10.00,
            'stock' => 5,
        ]);

        $response = $this->getJson('/api/products');
        $response->assertOk();

        $row = collect($response->json('data'))->firstWhere('id', $product->id);
        $this->assertNotNull($row);
        $this->assertNull($row['brand_id']);
        $this->assertNull($row['brand']);
    }

    public function test_api_product_locale_is_query_scoped_and_does_not_leak(): void
    {
        Category::create([
            'name' => ['en' => 'English toners', 'km' => 'ខ្មែរ', 'zh_CN' => '中文'],
            'slug' => 'localized-toners',
            'sort_order' => 2,
        ]);

        $response = $this->getJson('/api/categories?locale=km')->assertOk();
        $this->assertSame('ខ្មែរ', collect($response->json('data'))->firstWhere('slug', 'localized-toners')['name']);

        $response = $this->getJson('/api/categories?locale=zh_CN')->assertOk();
        $this->assertSame('中文', collect($response->json('data'))->firstWhere('slug', 'localized-toners')['name']);

        $response = $this->getJson('/api/categories')->assertOk();
        $this->assertSame('English toners', collect($response->json('data'))->firstWhere('slug', 'localized-toners')['name']);

        $this->assertSame('en', app()->getLocale());
    }

    public function test_api_categories_cache_is_isolated_by_requested_locale(): void
    {
        Category::create([
            'name' => ['en' => 'English cached', 'km' => 'ខ្មែរ cached'],
            'slug' => 'localized-cache-test',
            'sort_order' => 2,
        ]);

        $response = $this->getJson('/api/categories?locale=km')->assertOk();
        $this->assertSame('ខ្មែរ cached', collect($response->json('data'))->firstWhere('slug', 'localized-cache-test')['name']);

        $response = $this->getJson('/api/categories?locale=en')->assertOk();
        $this->assertSame('English cached', collect($response->json('data'))->firstWhere('slug', 'localized-cache-test')['name']);
    }

    public function test_api_rejects_unsupported_locale_on_product_index(): void
    {
        $this->getJson('/api/products?locale=fr')->assertUnprocessable();
    }

    public function test_api_categories_index(): void
    {
        $response = $this->getJson('/api/categories');
        $response->assertStatus(200);
        $response->assertJsonStructure(['data']);
    }
}
