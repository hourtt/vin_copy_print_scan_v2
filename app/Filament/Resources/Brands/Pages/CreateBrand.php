<?php

namespace App\Filament\Resources\Brands\Pages;

use App\Filament\Resources\Brands\BrandResource;
use App\Filament\Support\CreatesEnglishContent;
use Filament\Resources\Pages\CreateRecord;
use LaraZeus\SpatieTranslatable\Resources\Pages\CreateRecord\Concerns\Translatable;

class CreateBrand extends CreateRecord
{
    use CreatesEnglishContent, Translatable {
        CreatesEnglishContent::mountTranslatable insteadof Translatable;
        CreatesEnglishContent::getTranslatableLocales insteadof Translatable;
        CreatesEnglishContent::updatingActiveLocale insteadof Translatable;
    }

    protected static string $resource = BrandResource::class;
}
