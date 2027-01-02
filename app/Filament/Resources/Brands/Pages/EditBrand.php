<?php

namespace App\Filament\Resources\Brands\Pages;

use App\Filament\Resources\Brands\BrandResource;
use App\Filament\Support\EditsLocalizedContent;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;

class EditBrand extends EditRecord
{
    use EditsLocalizedContent, Translatable {
        EditsLocalizedContent::getUnvalidatedFormState insteadof Translatable;
        EditsLocalizedContent::updatingActiveLocale insteadof Translatable;
    }

    protected static string $resource = BrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            LocaleSwitcher::make()->label(__('admin.content_locale')),
            DeleteAction::make(),
        ];
    }
}
