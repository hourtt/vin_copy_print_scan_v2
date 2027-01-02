<?php

namespace App\Filament\Resources\Products\Tables;

use App\Filament\Support\CatalogLabels;
use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                CatalogLabels::nameColumn('category')
                    ->label(__('admin.category')),
                CatalogLabels::nameColumn('brand')
                    ->label(__('admin.brand')),
                // ProductForm's shared title uses ordinary text search and sorting.
                TextColumn::make('name')->label(__('admin.name'))->searchable()->sortable(),
                TextColumn::make('slug')
                    ->label(__('admin.slug'))
                    ->searchable(),
                TextColumn::make('price')
                    ->label(__('admin.price'))
                    ->money()
                    ->sortable(),
                TextColumn::make('discount_price')
                    ->label(__('admin.sale_price'))
                    ->money()
                    ->placeholder(__('admin.no_discount'))
                    ->sortable(),
                TextColumn::make('stock')
                    ->label(__('admin.stock'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('sales_count')
                    ->label(__('admin.units_sold'))
                    ->numeric()
                    ->sortable(),
                ImageColumn::make('image')
                    ->label(__('admin.product_image'))
                    ->disk('supabase'),
                IconColumn::make('is_featured')
                    ->label(__('admin.featured'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label(__('admin.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('admin.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('admin.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label(__('admin.category'))
                    ->options(fn (HasTable $livewire): array => CatalogLabels::options(Category::class, $livewire))
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->query(function (Builder $query, array $data): Builder {
                        $categoryIds = array_values(array_filter(
                            $data['values'] ?? [],
                            static fn (mixed $id): bool => filled($id),
                        ));

                        if (! count($categoryIds)) {
                            return $query;
                        }

                        if (Schema::hasColumn('categories', 'parent_id')) {
                            $categoryIds = static::includeCategoryDescendants($categoryIds);
                        }

                        return $query->whereIn('products.category_id', $categoryIds);
                    }),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->recordAction(null)
            ->recordUrl(null)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @param  array<int, int|string>  $categoryIds
     * @return array<int, int|string>
     */
    private static function includeCategoryDescendants(array $categoryIds): array
    {
        $seen = array_fill_keys($categoryIds, true);

        while ($categoryIds !== []) {
            $categoryIds = Category::query()
                ->whereIn('parent_id', $categoryIds)
                ->pluck('id')
                ->reject(static fn (int $id): bool => isset($seen[$id]))
                ->all();

            $seen += array_fill_keys($categoryIds, true);
        }

        return array_keys($seen);
    }
}
