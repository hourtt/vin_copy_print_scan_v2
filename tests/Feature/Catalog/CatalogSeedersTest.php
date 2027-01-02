<?php

namespace Tests\Feature\Catalog;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_seed_all_supported_locales_and_reruns_only_backfill_missing_keys(): void
    {
        $this->seed(CategorySeeder::class);
        $category = Category::where('slug', 'printers')->firstOrFail();
        $this->assertSame(['en', 'km', 'zh_CN'], array_keys($category->getTranslations('name')));

        $category->setTranslation('name', 'km', 'កែសម្រួលដោយអ្នកគ្រប់គ្រង');
        $category->setTranslations('description', ['en' => 'Admin description']);
        $category->sort_order = 27;
        $category->save();

        $this->seed(CategorySeeder::class);
        $category->refresh();

        $this->assertSame('កែសម្រួលដោយអ្នកគ្រប់គ្រង', $category->getTranslation('name', 'km', false));
        $this->assertNotEmpty($category->getTranslation('name', 'zh_CN', false));
        $this->assertSame('Admin description', $category->getTranslation('description', 'en', false));
        $this->assertNotEmpty($category->getTranslation('description', 'zh_CN', false));
        $this->assertSame(27, $category->sort_order);
    }

    public function test_products_seed_localized_descriptions_and_rerun_does_not_replace_admin_or_shared_data(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(ProductSeeder::class);
        $product = Product::where('slug', 'hp-laserjet-pro-m404dn')->firstOrFail();
        $this->assertSame(['en', 'km', 'zh_CN'], array_keys($product->getTranslations('description')));

        // ProductSeeder backfills descriptions without replacing the title shown in product cards.
        $product->name = 'Admin English title';
        $product->setTranslations('description', ['en' => 'Admin product description']);
        $product->price = 123.45;
        $product->stock = 77;
        $product->save();

        $this->seed(ProductSeeder::class);
        $product->refresh();

        $this->assertSame('Admin English title', $product->name);
        $this->assertSame('Admin product description', $product->getTranslation('description', 'en', false));
        $this->assertNotEmpty($product->getTranslation('description', 'km', false));
        $this->assertSame('123.45', $product->price);
        $this->assertSame(77, $product->stock);
    }

    public function test_missing_demo_products_are_not_recreated_on_a_populated_catalog(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(ProductSeeder::class);
        $product = Product::where('slug', 'hp-laserjet-pro-m404dn')->firstOrFail();
        $product->forceDelete();

        $this->seed(ProductSeeder::class);

        $this->assertDatabaseMissing('products', ['slug' => 'hp-laserjet-pro-m404dn']);
    }
}
