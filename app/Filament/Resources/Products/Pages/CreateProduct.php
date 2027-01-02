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
        CreatesEnglishContent::getTranslatableLocales insteadof Translatable;
        CreatesEnglishContent::updatingActiveLocale insteadof Translatable;
    }

    protected static string $resource = ProductResource::class;
}
