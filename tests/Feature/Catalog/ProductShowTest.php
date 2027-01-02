<?php

namespace Tests\Feature\Catalog;

use App\Models\Brand;
use App\Models\Category;
use App\Models\PrinterModel;
use App\Models\Product;
use Tests\TestCase;

class ProductShowTest extends TestCase
{
    public function test_product_show_renders_successfully(): void
    {
        $category = Category::firstOrCreate(['slug' => 'toners'], ['name' => 'Toners']);
        $brand = Brand::firstOrCreate(['slug' => 'hp'], ['name' => 'HP']);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'HP 58A Black Toner',
            'slug' => 'hp-58a-black-toner',
            'price' => 85.00,
            'stock' => 15,
            'description' => 'Original HP LaserJet Toner Cartridge.',
        ]);

        $model = PrinterModel::firstOrCreate(
            ['slug' => 'laserjet-pro-m404dn'],
            ['brand_id' => $brand->id, 'model_name' => 'LaserJet Pro M404dn']
        );
        $product->compatibleModels()->attach($model->id);

        $response = $this->get(route('products.show', $product));

        $response->assertStatus(200);
        $response->assertViewIs('products.show');
        $response->assertViewHas('product');
        $response->assertSee('HP 58A Black Toner');
        $response->assertSee('LaserJet Pro M404dn');
    }
    // products/show.blade.php uses the shared title and the active description/category locale.
    public function test_detail_keeps_the_english_title_while_localizing_descriptions(): void
    {
        $category = Category::factory()->create(['name' => ['en' => 'Toners', 'km' => 'ម្សៅទឹកថ្នាំ', 'zh_CN' => '墨粉盒']]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'HP 58A Black Toner',
            'description' => ['en' => 'Original cartridge', 'km' => 'ប្រអប់ដើម', 'zh_CN' => '原装墨粉盒'],
        ]);

        foreach (['km' => ['ម្សៅទឹកថ្នាំ', 'ប្រអប់ដើម'], 'zh_CN' => ['墨粉盒', '原装墨粉盒']] as $locale => [$categoryName, $description]) {
            $this->withSession(['locale' => $locale])->get('/products/'.$product->slug)
                ->assertOk()->assertSee('<title>HP 58A Black Toner |', false)
                ->assertSee($categoryName)->assertSee($description)->assertDontSee('Original cartridge');
        }
    }
}
