<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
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
                TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable(),
                TextColumn::make('brand.name')
                    ->label('Brand')
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('price')
                    ->money()
                    ->sortable(),
                TextColumn::make('discount_price')
                    ->label('Sale price')
                    ->money()
                    ->placeholder('No discount')
                    ->sortable(),
                TextColumn::make('stock')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('sales_count')
                    ->numeric()
                    ->sortable(),
                ImageColumn::make('image')
                    ->disk('supabase'),
                IconColumn::make('is_featured')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Category')
                    ->relationship('category', 'name')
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
