<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Brands\Pages\CreateBrand;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Models\Category;
use App\Models\Product;
class AdminFileUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }

    public function test_admin_can_create_brand_with_logo(): void
    {
        Storage::fake('supabase');

        $logo = UploadedFile::fake()->image('brand-logo.png');

        Livewire::actingAs($this->admin);

        Livewire::test(CreateBrand::class)
            ->fillForm([
                'name' => 'HP',
                'slug' => 'hp',
            ])
            ->set('data.logo', $logo)
            ->call('create')
            ->assertHasNoFormErrors();

        $brand = Brand::query()
            ->where('slug', 'hp')
            ->firstOrFail();

        $this->assertNotEmpty($brand->logo);
        $this->assertStringStartsWith('brands/hp/', $brand->logo);

        $files = Storage::disk('supabase')->allFiles('brands/hp');

        $this->assertCount(1, $files);
    }
    public function test_admin_can_create_product_with_image(): void
{
    Storage::fake('supabase');

    $category = Category::factory()->create([
        'name' => 'Printers',
        'slug' => 'printers',
    ]);

    $brand = Brand::factory()->create([
        'name' => 'HP',
        'slug' => 'hp',
    ]);

    $image = UploadedFile::fake()->image('printer.png');

    Livewire::actingAs($this->admin);

    Livewire::test(CreateProduct::class)
        ->fillForm([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'HP LaserJet',
            'slug' => 'hp-laserjet',
            'description' => 'Test printer',
            'price' => 650,
            'discount_price' => null,
            'stock' => 10,
            'sales_count' => 0,
            'is_featured' => true,
        ])
        ->set('data.image', $image)
        ->call('create')
        ->assertHasNoFormErrors();

    $product = Product::query()
        ->where('slug', 'hp-laserjet')
        ->firstOrFail();

    $this->assertNotEmpty($product->image);

    $this->assertStringStartsWith(
        'printers/hp/',
        $product->image
    );

    $files = Storage::disk('supabase')->allFiles('printers/hp');

    $this->assertCount(1, $files);
}
}