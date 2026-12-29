<?php

namespace Tests\Feature\Catalog;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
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

    public function test_unfiltered_catalog_loads_more_in_stable_grouped_batches_after_catalog_changes(): void
    {
        config(['catalog.paging.global_per_page' => 2]);

        // Equal prices are ordered by descending ID.
        $this->createCatalogProduct('Bravo Paper', 10, $this->category2);
        $alpha = $this->createCatalogProduct('Alpha Printer', 10);
        $deleted = $this->createCatalogProduct('Charlie Printer', 30);
        $delta = $this->createCatalogProduct('Delta Paper', 40, $this->category2);
        $this->createCatalogProduct('Echo Printer', 50);
        $this->createCatalogProduct('Foxtrot Paper', 60, $this->category2);

        $index = $this->get(route('product-catalog.index', ['sort' => 'price_asc']));
        $index->assertOk()->assertSee('Load more')->assertSee('Alpha Printer')->assertSee('Bravo Paper')
            ->assertDontSee('Charlie Printer');
        $this->assertSame($alpha->id, $index->viewData('products')->first()->id);
        $url = $index->viewData('catalogNextUrl');
        $query = $this->assertContinuationQuery($url, 2);
        $this->assertSame('price_asc', $query['sort']);

        $this->createCatalogProduct('New Printer', 5);
        $alpha->update(['price' => 100]);
        $delta->update(['price' => 6]);
        $deleted->delete();

        $batch = $this->getJson($url);
        $batch->assertOk()->assertJsonPath('count', 2)->assertJsonPath('hasMore', true)
            ->assertJsonCount(2, 'groups')
            ->assertJsonPath('groups.0.categoryId', $this->category2->id)
            ->assertJsonPath('groups.1.categoryId', $this->category1->id);
        $this->assertStringContainsString('Delta Paper', $batch->json('groups.0.html'));
        $this->assertStringContainsString('$6.00', $batch->json('groups.0.html'));
        $this->assertStringContainsString('Echo Printer', $batch->json('groups.1.html'));
        $batch->assertDontSee('New Printer')->assertDontSee('Charlie Printer')
            ->assertDontSee('Alpha Printer')->assertDontSee('Bravo Paper');

        $nextUrl = $batch->json('nextUrl');
        $this->assertSame($query['snapshot'], $this->assertContinuationQuery($nextUrl, 5)['snapshot']);
        $this->getJson($url)->assertOk()->assertExactJson($batch->json());
        $this->getJson($nextUrl)->assertOk()->assertJsonPath('count', 1)
            ->assertJsonPath('hasMore', false)->assertJsonPath('nextUrl', null)
            ->assertJsonCount(1, 'groups')->assertJsonPath('groups.0.categoryId', $this->category2->id)
            ->assertSee('Foxtrot Paper')->assertDontSee('Delta Paper')->assertDontSee('Echo Printer');
    }

    public function test_filtered_category_loads_more_in_snapshot_order_after_catalog_changes(): void
    {
        config(['catalog.paging.max_per_page' => 2]);

        $alpha = $this->createCatalogProduct('Alpha Printer', 10);
        $this->createCatalogProduct('Bravo Printer', 20);
        $deleted = $this->createCatalogProduct('Charlie Printer', 30);
        $outOfRange = $this->createCatalogProduct('Delta Printer', 40);
        $echo = $this->createCatalogProduct('Echo Printer', 50);
        $foxtrot = $this->createCatalogProduct('Foxtrot Printer', 60);
        $this->createCatalogProduct('Golf Printer', 70);
        $originallyOutOfRange = $this->createCatalogProduct('Hotel Printer', 100);

        $index = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'min_price' => 10,
            'max_price' => 90,
            'sort' => 'price_asc',
            'per_page' => 5,
        ]));
        $index->assertOk()->assertSee('Load more')->assertSee('Alpha Printer')->assertSee('Bravo Printer')
            ->assertDontSee('Charlie Printer');
        $section = $index->viewData('categorySections')->get($this->category1->id);
        $this->assertCount(2, $section['products']);
        $this->assertTrue($section['hasMore']);
        $url = $index->viewData('categoryNextUrls')[$this->category1->id];
        $query = $this->assertContinuationQuery($url, 2, 2);
        $this->assertSame([(string) $this->category1->id], $query['categories']);
        $this->assertSame('10', $query['min_price']);
        $this->assertSame('90', $query['max_price']);
        $this->assertSame('price_asc', $query['sort']);

        // Only snapshot members still matching the filter are eligible, in the original order.
        $this->createCatalogProduct('New Printer', 11);
        $alpha->update(['price' => 80]);
        $echo->update(['price' => 15]);
        $foxtrot->update(['price' => 12]);
        $outOfRange->update(['price' => 95]);
        $originallyOutOfRange->update(['price' => 35]);
        $deleted->delete();

        $batch = $this->getJson($url);
        $batch->assertOk()->assertJsonPath('count', 2)->assertJsonPath('hasMore', true)
            ->assertSeeInOrder(['Echo Printer', 'Foxtrot Printer'])->assertSee('$12.00')
            ->assertDontSee('New Printer')->assertDontSee('Alpha Printer')->assertDontSee('Bravo Printer')
            ->assertDontSee('Charlie Printer')->assertDontSee('Delta Printer')->assertDontSee('Hotel Printer');

        $nextUrl = $batch->json('nextUrl');
        $this->assertSame($query['snapshot'], $this->assertContinuationQuery($nextUrl, 6, 2)['snapshot']);
        $this->getJson($url)->assertOk()->assertExactJson($batch->json());
        $this->getJson($nextUrl)->assertOk()->assertJsonPath('count', 1)
            ->assertJsonPath('hasMore', false)->assertJsonPath('nextUrl', null)
            ->assertSee('Golf Printer')->assertDontSee('Foxtrot Printer')->assertDontSee('Hotel Printer');
    }

    public function test_unfiltered_catalog_keeps_numeric_pages_on_the_index(): void
    {
        config(['catalog.paging.global_per_page' => 2]);

        foreach (range(1, 5) as $i) {
            $this->createCatalogProduct("Paged Printer {$i}", $i * 10);
        }

        $index = $this->get(route('product-catalog.index', ['sort' => 'price_asc', 'page' => 2]));
        $index->assertOk()->assertSee('Paged Printer 3')->assertSee('Paged Printer 4')
            ->assertDontSee('Paged Printer 2')->assertDontSee('Paged Printer 5');
        $this->assertSame(2, $index->viewData('products')->currentPage());
        $url = $index->viewData('catalogNextUrl');
        $this->assertContinuationQuery($url, 4);

        $this->getJson($url)->assertOk()->assertJsonPath('count', 1)
            ->assertJsonPath('hasMore', false)->assertJsonPath('nextUrl', null)
            ->assertSee('Paged Printer 5')->assertDontSee('Paged Printer 4');
    }

    public function test_load_more_keeps_the_active_price_filter(): void
    {
        $this->createCatalogProduct('Entry Printer', 10000);
        $this->createCatalogProduct('Pro Printer', 15000);
        $this->createCatalogProduct('Budget Printer', 120);

        $index = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'min_price' => 10000,
            'max_price' => 20000,
            'sort' => 'price_asc',
            'per_page' => 1,
        ]))->assertOk()->assertSee('Entry Printer')->assertDontSee('Pro Printer');

        $this->getJson($index->viewData('categoryNextUrls')[$this->category1->id])
            ->assertOk()->assertJsonPath('count', 1)->assertJsonPath('hasMore', false)
            ->assertSee('Pro Printer')->assertDontSee('Budget Printer');
    }

    public function test_load_more_rejects_a_category_outside_the_filter(): void
    {
        $this->createCatalogProduct('Printer Alfa', 100);
        $this->createCatalogProduct('Printer Beta', 200);

        $index = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'per_page' => 1,
        ]))->assertOk();
        $url = $index->viewData('categoryNextUrls')[$this->category1->id];
        $this->getJson($url)->assertOk();

        $this->getJson(route('product-catalog.more', [
            'category' => $this->category2->id,
        ] + $this->continuationQuery($url)))->assertNotFound();
    }

    public function test_load_more_rejects_changes_to_the_snapshot_scope(): void
    {
        config(['catalog.paging.global_per_page' => 1]);
        $this->createCatalogProduct('Printer Alfa', 100);
        $this->createCatalogProduct('Printer Beta', 200);

        $global = $this->get(route('product-catalog.index', ['sort' => 'price_asc']))->assertOk();
        $globalQuery = $this->continuationQuery($global->viewData('catalogNextUrl'));
        $this->getJson(route('product-catalog.more-all', ['sort' => 'price_desc'] + $globalQuery))->assertNotFound();

        $filtered = $this->get(route('product-catalog.index', [
            'categories' => [$this->category1->id],
            'min_price' => 10,
            'per_page' => 1,
        ]))->assertOk();
        $categoryQuery = ['category' => $this->category1->id] +
            $this->continuationQuery($filtered->viewData('categoryNextUrls')[$this->category1->id]);
        $this->getJson(route('product-catalog.more', ['min_price' => 20] + $categoryQuery))->assertNotFound();
        $this->getJson(route('product-catalog.more', ['per_page' => 2] + $categoryQuery))->assertNotFound();
    }

    public function test_load_more_returns_gone_for_missing_snapshots_and_old_page_only_urls(): void
    {
        $categoryQuery = ['category' => $this->category1->id, 'categories' => [$this->category1->id]];
        $unknownSnapshot = ['snapshot' => (string) Str::uuid(), 'position' => 2, 'per_page' => 2];

        $this->getJson(route('product-catalog.more-all', ['page' => 2]))->assertGone();
        $this->getJson(route('product-catalog.more', ['page' => 2] + $categoryQuery))->assertGone();
        $this->getJson(route('product-catalog.more-all', $unknownSnapshot))->assertGone();
        $this->getJson(route('product-catalog.more', $unknownSnapshot + $categoryQuery))->assertGone();
    }

    public function test_grouped_and_filtered_continuations_expire_at_the_configured_ttl(): void
    {
        config([
            'catalog.paging.global_per_page' => 1,
            'catalog.paging.per_page' => 1,
            'catalog.paging.snapshot_ttl' => 60,
        ]);
        $this->createCatalogProduct('Printer Alfa', 100);
        $this->createCatalogProduct('Printer Beta', 200);

        $startedAt = $this->freezeSecond();
        try {
            $global = $this->get(route('product-catalog.index'))->assertOk();
            $filtered = $this->get(route('product-catalog.index', ['categories' => [$this->category1->id]]))->assertOk();
            $urls = [$global->viewData('catalogNextUrl'), $filtered->viewData('categoryNextUrls')[$this->category1->id]];

            $this->travelTo($startedAt->copy()->addSeconds(59));
            foreach ($urls as $url) {
                $this->getJson($url)->assertOk()->assertJsonPath('count', 1);
            }

            $this->travelTo($startedAt->copy()->addSeconds(60));
            foreach ($urls as $url) {
                $this->getJson($url)->assertGone();
            }
        } finally {
            $this->travelBack();
        }
    }

    private function createCatalogProduct(string $name, int $price, ?Category $category = null): Product
    {
        return Product::create([
            'category_id' => ($category ?? $this->category1)->id,
            'name' => $name,
            'slug' => Str::slug($name),
            'price' => $price,
            'stock' => 5,
        ]);
    }

    private function continuationQuery(string $url): array
    {
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        return $query;
    }

    private function assertContinuationQuery(string $url, int $position, ?int $perPage = null): array
    {
        $query = $this->continuationQuery($url);
        $this->assertArrayNotHasKey('page', $query);
        $this->assertTrue(Str::isUuid($query['snapshot'] ?? ''));
        $this->assertSame((string) $position, $query['position'] ?? null);
        if ($perPage !== null) {
            $this->assertSame((string) $perPage, $query['per_page'] ?? null);
        }

        return $query;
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
