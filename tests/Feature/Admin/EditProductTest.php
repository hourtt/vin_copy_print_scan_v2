<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\PrinterModel;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Resources\Events\RecordSaved;
use Filament\Resources\Events\RecordUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class EditProductTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Livewire::actingAs(User::factory()->create(['role' => 'admin']));
        Storage::fake('supabase');
        $category = Category::factory()->create();
        $brand = Brand::factory()->create();
        $this->product = Product::factory()->for($category)->for($brand)->create([
            'name' => 'Original product',
            'price' => 100,
            'discount_price' => null,
        ]);
    }

    public function test_unchanged_and_reverted_edits_cannot_be_saved(): void
    {
        $saved = 'eloquent.saved: '.Product::class;
        Event::fake([$saved, RecordSaved::class, RecordUpdated::class]);
        $save = TestAction::make('save')->schemaComponent('form-actions', schema: 'content');

        Livewire::test(EditProduct::class, ['record' => $this->product->getRouteKey()])
            ->assertActionDisabled($save)
            ->call('save')
            ->assertNoRedirect()
            ->set('data.name', 'Edited product')
            ->assertActionEnabled($save)
            ->set('data.name', $this->product->name)
            ->set('data.price', '100.0')
            ->set('data.discount_price', '0')
            ->assertActionDisabled($save)
            ->call('save')
            ->assertNoRedirect();

        Event::assertNotDispatched($saved);
        Event::assertNotDispatched(RecordSaved::class);
        Event::assertNotDispatched(RecordUpdated::class);
        $this->assertSame('Original product', $this->product->refresh()->name);
    }

    public function test_valid_edit_redirects_to_the_product_list(): void
    {
        Livewire::test(EditProduct::class, ['record' => $this->product->getRouteKey()])
            ->fillForm(['name' => 'Updated product'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(ProductResource::getUrl('index'));

        $this->assertSame('Updated product', $this->product->refresh()->name);
    }

    public function test_compatible_models_can_be_saved_without_changing_other_fields(): void
    {
        $model = PrinterModel::factory()->for($this->product->brand)->create();

        Livewire::test(EditProduct::class, ['record' => $this->product->getRouteKey()])
            ->set('data.compatibleModels', [(string) $model->getKey()])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(ProductResource::getUrl('index'));

        $this->assertTrue($this->product->compatibleModels()->whereKey($model->getKey())->exists());
    }

    public function test_an_image_can_be_saved_without_changing_other_fields(): void
    {
        Livewire::test(EditProduct::class, ['record' => $this->product->getRouteKey()])
            ->set('data.image', UploadedFile::fake()->image('product.png'))
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(ProductResource::getUrl('index'));

        $this->assertNotEmpty($this->product->refresh()->image);
        Storage::disk('supabase')->assertExists($this->product->image);
    }

    public function test_invalid_edit_stays_on_the_edit_page(): void
    {
        Livewire::test(EditProduct::class, ['record' => $this->product->getRouteKey()])
            ->fillForm(['name' => ''])
            ->call('save')
            ->assertHasFormErrors(['name' => 'required'])
            ->assertNoRedirect();

        $this->assertSame('Original product', $this->product->refresh()->name);
    }
}
