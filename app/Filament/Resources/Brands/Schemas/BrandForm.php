<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Get;
class BrandForm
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
                        : (is_a($livewire, CreateRecord::class) ? __('admin.english_creation') : null))
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label(__('admin.slug'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                FileUpload::make('logo')
                    ->label(__('admin.brand_logo'))
                    ->image()
                    ->disk('supabase')
                    ->directory(function (Get $get): string {
                        $slug = $get('slug');

                        return 'brands/' . (
                            $slug
                            ? Str::slug($slug)
                            : 'uncategorized'
                        );
                    })
                    ->maxSize(5120)
                    // SVG is intentionally rejected: it can contain scripts/active
                    // markup and is served from a public bucket (stored-XSS risk).
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'image/jpg'
                    ]),
            ]);
    }
}
