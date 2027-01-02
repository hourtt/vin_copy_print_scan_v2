<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Support\CreatesEnglishContent;
use Filament\Resources\Pages\CreateRecord;
use LaraZeus\SpatieTranslatable\Resources\Pages\CreateRecord\Concerns\Translatable;

class CreateProduct extends CreateRecord
{
    use CreatesEnglishContent, Translatable {
        CreatesEnglishContent::mountTranslatable insteadof Translatable;
        CreatesEnglishContent::getUnvalidatedFormState insteadof Translatable;
        CreatesEnglishContent::updatingActiveLocale insteadof Translatable;
        CreatesEnglishContent::updatedActiveLocale insteadof Translatable;
    }

    // ProductForm validates the shared title; the locale switcher edits descriptions only.
    protected function beforeValidate(): void {}

    protected static string $resource = ProductResource::class;
}
