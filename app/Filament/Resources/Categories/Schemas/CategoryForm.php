<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Enums\CategoryType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('admin.name'))
                    ->required(fn ($livewire): bool => $livewire instanceof CreateRecord)
                    ->helperText(fn ($livewire): ?string => $livewire->activeLocale !== 'en'
                        ? __('admin.translation_fallback')
                        : (is_a($livewire, CreateRecord::class) ? __('admin.english_creation') : null)),
                TextInput::make('slug')
                    ->label(__('admin.slug'))
                    ->required(),
                Select::make('type')
                    ->label(__('admin.type'))
                    ->options(
                        collect(CategoryType::cases())
                            ->mapWithKeys(fn (CategoryType $type) => [$type->value => __('admin.category_types.'.$type->value)])
                            ->all()
                    )
                    ->required()
                    ->default(CategoryType::Printer->value),
                Textarea::make('description')
                    ->label(__('admin.description'))
                    ->helperText(fn ($livewire): ?string => $livewire->activeLocale === 'en' ? null : __('admin.translation_description_fallback'))
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('icon')
                    ->label(__('admin.icon'))
                    ->default(null),
                TextInput::make('sort_order')
                    ->label(__('admin.sort_order'))
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
