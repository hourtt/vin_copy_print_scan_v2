<?php

namespace App\Filament\Resources\Brands\Tables;

use App\Filament\Support\CatalogLabels;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->disk('supabase')
                    ->circular(),
                CatalogLabels::nameColumn()->label(__('admin.name')),
                TextColumn::make('slug')
                    ->label(__('admin.slug'))
                    ->searchable(),
                TextColumn::make('printer_models_count')
                    ->counts('printerModels')
                    ->label(__('admin.printer_models'))
                    ->sortable(),
                TextColumn::make('products_count')
                    ->counts('products')
                    ->label(__('admin.products'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('admin.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
