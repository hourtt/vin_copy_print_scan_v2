<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Support\CreatesEnglishContent;
use Filament\Resources\Pages\CreateRecord;
use LaraZeus\SpatieTranslatable\Resources\Pages\CreateRecord\Concerns\Translatable;

class CreateCategory extends CreateRecord
{
    use CreatesEnglishContent, Translatable {
        CreatesEnglishContent::mountTranslatable insteadof Translatable;
        CreatesEnglishContent::getUnvalidatedFormState insteadof Translatable;
        CreatesEnglishContent::updatingActiveLocale insteadof Translatable;
        CreatesEnglishContent::updatedActiveLocale insteadof Translatable;
        CreatesEnglishContent::beforeValidate insteadof Translatable;
    }

    protected static string $resource = CategoryResource::class;
}
