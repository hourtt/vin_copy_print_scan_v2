<?php

namespace Tests\Feature\Catalog;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class CatalogFilterTest extends TestCase
{
    private Category $category1;

    private Category $category2;

    private Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category1 = Category::firstOrCreate(['slug' => 'printers'], ['name' => 'Printers']);
        $this->category2 = Category::firstOrCreate(['slug' => 'paper'], ['name' => 'Paper']);
        $this->brand = Brand::firstOrCreate(['slug' => 'canon'], ['name' => 'Canon']);
    }

    public function test_catalog_renders_with_pagination_and_categories(): void
    {
        Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Test Product 1',
            'slug' => 'test-product-1',
            'price' => 100.00,
            'stock' => 5,
        ]);

        $response = $this->get(route('product-catalog.index'));

        $response->assertStatus(200);
        $response->assertViewIs('products-catalog.index');
        $response->assertViewHasAll(['products', 'catalogCategories', 'items']);
    }

    public function test_catalog_filters_by_category_ids(): void
    {
        $product1 = Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Printer Alfa',
            'slug' => 'printer-alfa',
            'price' => 100.00,
            'stock' => 5,
        ]);

        $product2 = Product::create([
            'category_id' => $this->category2->id,
            'name' => 'Paper Beta',
            'slug' => 'paper-beta',
            'price' => 15.00,
            'stock' => 50,
        ]);

        $response = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
        ]));

        $response->assertStatus(200);
        $response->assertSee('Printer Alfa');
        $response->assertDontSee('Paper Beta');
        $this->assertSectionIds($response, [$this->category1->id]);

        $multiResponse = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id, $this->category2->id],
        ]));

        $multiResponse->assertStatus(200);
        $multiResponse->assertSee('Printer Alfa');
        $multiResponse->assertSee('Paper Beta');
        $this->assertSectionIds($multiResponse, [$this->category1->id, $this->category2->id]);
    }

    /**
     * Assert the filtered catalog rendered a section for exactly these categories.
     *
     * @param  array<int, int>  $expected
     */
    private function assertSectionIds($response, array $expected): void
    {
        $sections = $response->viewData('categorySections');
        $actual = $sections->keys()->sort()->values()->all();
        sort($expected);

        $this->assertSame($expected, $actual);
    }

    public function test_catalog_filters_by_price_range(): void
    {
        $cheap = Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Cheap Product',
            'slug' => 'cheap-product',
            'price' => 20.00,
            'stock' => 5,
        ]);

        $expensive = Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Expensive Product',
            'slug' => 'expensive-product',
            'price' => 200.00,
            'stock' => 5,
        ]);

        $response = $this->get(route('product-catalog.index', [
            'min_price' => 50,
            'max_price' => 250,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Expensive Product');
        $response->assertDontSee('Cheap Product');

        // A price filter without a category renders only the categories with matches.
        $this->assertSectionIds($response, [$this->category1->id]);
        $this->assertTrue(
            $response->viewData('categorySections')->get($this->category1->id)['products']->contains('id', $expensive->id)
        );
    }

    public function test_catalog_sorting_orders_correctly(): void
    {
        $p1 = Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Product 1',
            'slug' => 'product-1',
            'price' => 50.00,
            'stock' => 5,
        ]);

        $p2 = Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Product 2',
            'slug' => 'product-2',
            'price' => 150.00,
            'stock' => 5,
        ]);

        // Price Ascending
        $responseAsc = $this->get(route('product-catalog.index', ['sort' => 'price_asc']));
        $responseAsc->assertStatus(200);
        $firstAsc = $responseAsc->viewData('products')->first();
        $this->assertEquals($p1->id, $firstAsc->id);

        // Price Descending
        $responseDesc = $this->get(route('product-catalog.index', ['sort' => 'price_desc']));
        $responseDesc->assertStatus(200);
        $firstDesc = $responseDesc->viewData('products')->first();
        $this->assertEquals($p2->id, $firstDesc->id);
    }

    public function test_invalid_filter_input_returns_validation_error(): void
    {
        // categories not an array
        $response = $this->getJson(route('product-catalog.index', [
            'categories' => 'not-an-array',
        ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['categories']);
    }

    public function test_empty_category_keeps_the_generic_message(): void
    {
        // No products at all in this category.
        $response = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'min_price' => 10000,
            'max_price' => 20000,
        ]));

        $response->assertStatus(200);
        $response->assertSee('No items or products available for this category');
        $response->assertDontSee('No products found within the selected price range');
    }

    public function test_category_with_products_outside_price_range_shows_price_range_message(): void
    {
        Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Budget Printer',
            'slug' => 'budget-printer',
            'price' => 120.00,
            'stock' => 5,
        ]);

        $response = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'min_price' => 10000,
            'max_price' => 20000,
        ]));

        $response->assertStatus(200);
        $response->assertSee('No products found within the selected price range ($10,000–$20,000).', false);
        $response->assertDontSee('No items or products available for this category');
    }

    public function test_products_inside_price_range_are_displayed(): void
    {
        $inRange = Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Pro Printer',
            'slug' => 'pro-printer',
            'price' => 15000.00,
            'stock' => 5,
        ]);

        $outOfRange = Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Budget Printer',
            'slug' => 'budget-printer',
            'price' => 120.00,
            'stock' => 5,
        ]);

        $response = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'min_price' => 10000,
            'max_price' => 20000,
        ]));

        $response->assertStatus(200);
        $section = $response->viewData('categorySections')->get($this->category1->id);
        $this->assertTrue($section['products']->contains('id', $inRange->id));
        $this->assertFalse($section['products']->contains('id', $outOfRange->id));

        $response->assertSee('Pro Printer');
        $response->assertDontSee('Budget Printer');
        $response->assertDontSee('No products found within the selected price range');
    }

    public function test_each_selected_category_gets_its_own_empty_state(): void
    {
        $emptyCategory = Category::firstOrCreate(['slug' => 'inks'], ['name' => 'Inks']);

        // Printers: one product, outside the range.
        Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Budget Printer',
            'slug' => 'budget-printer',
            'price' => 120.00,
            'stock' => 5,
        ]);

        // Paper: one product, inside the range.
        Product::create([
            'category_id' => $this->category2->id,
            'name' => 'Premium Paper',
            'slug' => 'premium-paper',
            'price' => 15000.00,
            'stock' => 5,
        ]);

        $response = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id, $this->category2->id, $emptyCategory->id],
            'min_price' => 10000,
            'max_price' => 20000,
        ]));

        $response->assertStatus(200);
        $response->assertSee('No products found within the selected price range ($10,000–$20,000).', false);
        $response->assertSee('No items or products available for this category');
        $response->assertSee('Premium Paper');

        $counts = $response->viewData('categoryCounts');
        $this->assertSame(1, $counts[$this->category1->id]['total']);
        $this->assertSame(0, $counts[$this->category1->id]['matches']);
        $this->assertSame(1, $counts[$this->category2->id]['total']);
        $this->assertSame(1, $counts[$this->category2->id]['matches']);
        $this->assertArrayNotHasKey($emptyCategory->id, $counts);
    }

    public function test_filtered_categories_are_not_split_across_pages(): void
    {
        // Paper's only in-range product is created first, so "recommended"
        // (newest first) would put it behind the printers if results were paged.
        $paper = Product::create([
            'category_id' => $this->category2->id,
            'name' => 'Premium Paper',
            'slug' => 'premium-paper',
            'price' => 15000.00,
            'stock' => 5,
        ]);

        for ($i = 1; $i <= 12; $i++) {
            Product::create([
                'category_id' => $this->category1->id,
                'name' => "Printer {$i}",
                'slug' => "printer-{$i}",
                'price' => 15000.00,
                'stock' => 5,
            ]);
        }

        $query = [
            'categories' => [$this->category1->id, $this->category2->id],
            'min_price' => 10000,
            'max_price' => 20000,
        ];

        $response = $this->get(route('product-catalog.index', $query + ['page' => 1]));

        $response->assertStatus(200);
        $response->assertSee('Premium Paper');
        $response->assertSee('Printer 12');
        $response->assertDontSee('No items or products available for this category');
        $response->assertDontSee('No products found within the selected price range');
        $response->assertDontSee('available on other pages');

        $sections = $response->viewData('categorySections');
        $this->assertCount(12, $sections->get($this->category1->id)['products']);
        $this->assertFalse($sections->get($this->category1->id)['hasMore']);
        $this->assertTrue($sections->get($this->category2->id)['products']->contains('id', $paper->id));

        // A stale page parameter must not hide matches either.
        $pageTwo = $this->get(route('product-catalog.index', $query + ['page' => 2]));

        $pageTwo->assertStatus(200);
        $pageTwo->assertSee('Premium Paper');
        $pageTwo->assertSee('Printer 12');
    }

    public function test_unfiltered_catalog_loads_more_in_stable_batches(): void
    {
        config(['catalog.paging.global_per_page' => 2]);

        foreach (range(1, 5) as $i) {
            Product::create([
                'category_id' => $i % 2 ? $this->category1->id : $this->category2->id,
                'name' => "Catalog Item {$i}",
                'slug' => "catalog-item-{$i}",
                'price' => 100,
                'stock' => 5,
            ]);
        }

        $index = $this->get(route('product-catalog.index', ['sort' => 'price_asc']));
        $index->assertOk()->assertSee('Load more')->assertSee('Catalog Item 5')->assertSee('Catalog Item 4')
            ->assertDontSee('Catalog Item 3');

        $pageTwo = $this->getJson($index->viewData('catalogNextUrl'));
        $pageTwo->assertOk()->assertJsonPath('count', 2)->assertJsonPath('hasMore', true)
            ->assertSee('Catalog Item 3')->assertSee('Catalog Item 2')->assertDontSee('Catalog Item 4');

        $this->getJson($pageTwo->json('nextUrl'))->assertOk()->assertJsonPath('count', 1)
            ->assertJsonPath('nextUrl', null)->assertSee('Catalog Item 1')->assertDontSee('Catalog Item 2');
    }

    public function test_category_section_loads_more_pages_on_demand(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Product::create([
                'category_id' => $this->category1->id,
                'name' => "Printer {$i}",
                'slug' => "printer-{$i}",
                'price' => 100.00,
                'stock' => 5,
            ]);
        }

        $query = ['categories' => [$this->category1->id], 'per_page' => 2];

        $index = $this->get(route('product-catalog.index', $query));
        $index->assertStatus(200);
        $index->assertSee('Load more');
        $index->assertSee('Printer 5');
        $index->assertDontSee('Printer 3');

        $section = $index->viewData('categorySections')->get($this->category1->id);
        $this->assertCount(2, $section['products']);
        $this->assertTrue($section['hasMore']);

        $pageTwo = $this->getJson(route('product-catalog.more', ['category' => $this->category1->id, 'page' => 2] + $query));
        $pageTwo->assertStatus(200);
        $pageTwo->assertJson(['count' => 2, 'hasMore' => true]);
        $pageTwo->assertSee('Printer 3')->assertSee('Printer 2')->assertDontSee('Printer 4');

        $pageThree = $this->getJson($pageTwo->json('nextUrl'));
        $pageThree->assertStatus(200);
        $pageThree->assertJson(['count' => 1, 'hasMore' => false]);
        $pageThree->assertSee('Printer 1')->assertDontSee('Printer 2')->assertJsonPath('nextUrl', null);
    }

    public function test_load_more_keeps_the_active_price_filter(): void
    {
        Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Pro Printer',
            'slug' => 'pro-printer',
            'price' => 15000.00,
            'stock' => 5,
        ]);

        Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Budget Printer',
            'slug' => 'budget-printer',
            'price' => 120.00,
            'stock' => 5,
        ]);

        $response = $this->getJson(route('product-catalog.more', [
            'category' => $this->category1->id,
            'categories' => [$this->category1->id],
            'min_price' => 10000,
            'max_price' => 20000,
            'page' => 1,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Pro Printer');
        $response->assertDontSee('Budget Printer');
    }

    public function test_load_more_rejects_a_category_outside_the_filter(): void
    {
        Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Printer Alfa',
            'slug' => 'printer-alfa',
            'price' => 100.00,
            'stock' => 5,
        ]);

        $response = $this->getJson(route('product-catalog.more', [
            'category' => $this->category2->id,
            'categories' => [$this->category1->id],
            'page' => 2,
        ]));

        $response->assertStatus(404);
    }

    public function test_price_range_label_covers_partial_ranges(): void
    {
        Product::create([
            'category_id' => $this->category1->id,
            'name' => 'Budget Printer',
            'slug' => 'budget-printer',
            'price' => 120.00,
            'stock' => 5,
        ]);

        $minOnly = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'min_price' => 10000,
        ]));

        $minOnly->assertSee('No products found within the selected price range ($10,000+).', false);

        $maxOnly = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'max_price' => 100,
        ]));

        $maxOnly->assertSee('No products found within the selected price range (up to $100).', false);
    }
}
