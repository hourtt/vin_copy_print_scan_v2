<?php

namespace App\Filament\Resources\PrinterModels\Tables;

use App\Filament\Support\CatalogLabels;
use App\Models\Brand;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PrinterModelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                CatalogLabels::nameColumn('brand')
                    ->label(__('admin.brand')),
                TextColumn::make('model_name')
                    ->label(__('admin.model_name'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('slug')
                    ->label(__('admin.slug'))
                    ->searchable(),
                TextColumn::make('compatible_products_count')
                    ->counts('compatibleProducts')
                    ->label(__('admin.compatible_supplies'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('admin.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('brand')
                    ->label(__('admin.brand'))
                    ->attribute('brand_id')
                    ->options(fn (): array => CatalogLabels::options(Brand::class))
                    ->searchable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->recordAction(null)
            ->recordUrl(null)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
