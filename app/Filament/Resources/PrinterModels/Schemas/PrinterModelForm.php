<?php

namespace App\Filament\Resources\PrinterModels\Schemas;

use App\Filament\Support\CatalogLabels;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PrinterModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                CatalogLabels::relationship(Select::make('brand_id'), 'brand')
                    ->label(__('admin.brand'))
                    ->searchable()
                    ->required(),
                TextInput::make('model_name')
                    ->label(__('admin.model_name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label(__('admin.slug'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                CatalogLabels::relationship(Select::make('compatibleProducts'), 'compatibleProducts')
                    ->multiple()
                    ->searchable()
                    ->label(__('admin.compatible_products'))
                    ->columnSpanFull(),
            ]);
    }
}
