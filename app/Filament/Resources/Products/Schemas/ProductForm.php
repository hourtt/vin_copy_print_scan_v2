<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\CatalogLabels;
use App\Models\Brand;
use App\Models\Category;
use App\Models\PrinterModel;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                CatalogLabels::relationship(Select::make('category_id'), 'category')
                    ->label(__('admin.category'))
                    ->searchable()
                    ->live()
                    ->required(),
                CatalogLabels::relationship(Select::make('brand_id'), 'brand')
                    ->label(__('admin.brand'))
                    ->searchable()
                    ->live()
                    ->required(),
                TextInput::make('name')
                    ->label(__('admin.name'))
                    ->required(fn ($livewire): bool => $livewire instanceof CreateRecord)
                    ->helperText(fn ($livewire): ?string => $livewire->activeLocale !== 'en'
                        ? __('admin.translation_fallback')
                        : (is_a($livewire, CreateRecord::class) ? __('admin.english_creation') : null)),
                TextInput::make('slug')
                    ->label(__('admin.slug'))
                    ->required(),
                Textarea::make('description')
                    ->label(__('admin.description'))
                    ->helperText(fn ($livewire): ?string => $livewire->activeLocale === 'en' ? null : __('admin.translation_description_fallback'))
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label(__('admin.price'))
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('discount_price')
                    ->label(__('admin.sale_price_optional'))
                    ->numeric()
                    ->minValue(0)
                    ->default(null)
                    ->placeholder(__('admin.no_discount_hint'))
                    ->helperText(__('admin.sale_hint'))
                    ->dehydrateStateUsing(fn ($state) => filled($state) && (float) $state > 0 ? $state : null)
                    ->prefix('$'),
                TextInput::make('stock')
                    ->label(__('admin.stock'))
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('sales_count')
                    ->label(__('admin.units_sold'))
                    ->required()
                    ->numeric()
                    ->default(0),
                FileUpload::make('image')
                    ->label(__('admin.product_image'))
                    ->image()
                    ->disk('supabase')
                    ->directory(function (Get $get): string {
                        $categoryId = $get('category_id');
                        $brandId = $get('brand_id');
                        $categorySlug = $categoryId ? Category::whereKey($categoryId)->value('slug') : null;
                        $brandSlug = $brandId ? Brand::whereKey($brandId)->value('slug') : null;
                        if (!$categorySlug) {
                            return 'uncategorized';
                        }
                        return $brandSlug
                            ? Str::slug($categorySlug) . '/' . Str::slug($brandSlug)
                            : Str::slug($categorySlug) . '/unbranded';
                    })->maxSize(5120)
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/jpg',
                        'image/png',
                        'image/webp',
                    ])
                    ->helperText(
                        __('admin.image_folders')
                    ),
                Select::make('compatibleModels')
                    ->relationship(
                        name: 'compatibleModels',
                        titleAttribute: 'model_name',
                        modifyQueryUsing: fn (Builder $query) => $query->with('brand')->orderBy('model_name'),
                    )
                    ->getOptionLabelFromRecordUsing(fn (PrinterModel $record): string => $record->full_name ?: $record->model_name)
                    ->multiple()
                    ->searchable()
                    ->label(__('admin.compatible_printer_models'))
                    ->helperText(__('admin.compatible_models_hint'))
                    ->columnSpanFull(),
                KeyValue::make('specifications')
                    ->label(__('admin.specifications'))
                    ->keyLabel(__('admin.specification'))
                    ->valueLabel(__('admin.value'))
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->label(__('admin.featured'))
                    ->required(),
            ]);
    }
}
