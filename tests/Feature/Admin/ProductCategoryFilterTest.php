<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Filament\Tables\Filters\SelectFilter;
use Livewire\Livewire;
use Tests\TestCase;

class ProductCategoryFilterTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }

    public function test_products_table_category_filter_is_dynamic_and_filters_with_deleted_records(): void
    {
        $printers = Category::create([
            'name' => 'Printers',
            'slug' => 'printers',
            'type' => 'printer',
        ]);
        $toners = Category::create([
            'name' => 'Toners',
            'slug' => 'toners',
            'type' => 'toner',
        ]);
        $paper = Category::create([
            'name' => 'Paper',
            'slug' => 'paper',
            'type' => 'paper',
        ]);
        $addedLater = Category::create([
            'name' => 'Maintenance Kits',
            'slug' => 'maintenance-kits',
            'type' => 'accessories',
        ]);

        $printerProduct = $this->createProduct($printers, 'Printer');
        $tonerProduct = $this->createProduct($toners, 'Toner');
        $paperProduct = $this->createProduct($paper, 'Paper');
        $deletedToner = $this->createProduct($toners, 'Deleted Toner');
        $deletedToner->delete();

        $component = Livewire::actingAs($this->admin)
            ->test(ListProducts::class)
            ->assertTableFilterExists('category', function (SelectFilter $filter) use ($addedLater): bool {
                $options = $filter->getRelationshipQuery()->pluck('name', 'id')->all();

                return $filter->hasRelationship()
                    && $filter->getRelationshipName() === 'category'
                    && $filter->isMultiple()
                    && $filter->getSearchable() === true
                    && $filter->isPreloaded()
                    && $options[$addedLater->id] === 'Maintenance Kits';
            })
            ->assertCanSeeTableRecords([$printerProduct, $tonerProduct, $paperProduct])
            ->assertCanNotSeeTableRecords([$deletedToner]);

        $component
            ->filterTable('category', [$printers->id, $toners->id])
            ->filterTable('trashed', true)
            ->call('applyTableFilters')
            ->assertCanSeeTableRecords([$printerProduct, $tonerProduct, $deletedToner])
            ->assertCanNotSeeTableRecords([$paperProduct]);

        $component
            ->call('resetTableFiltersForm')
            ->assertCanSeeTableRecords([$printerProduct, $tonerProduct, $paperProduct])
            ->assertCanNotSeeTableRecords([$deletedToner]);
    }

    private function createProduct(Category $category, string $name): Product
    {
        return Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => str($name)->slug(),
            'price' => 100,
            'stock' => 10,
            'sales_count' => 0,
            'is_featured' => false,
        ]);
    }
}
