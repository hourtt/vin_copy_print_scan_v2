<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\ListRecords\Concerns\Translatable;

class ListCategories extends ListRecords
{
    use Translatable;

    protected static string $resource = CategoryResource::class;

    public function mountTranslatable(): void
    {
        $this->activeLocale ??= in_array(app()->getLocale(), $this->getTranslatableLocales(), true)
            ? app()->getLocale()
            : static::getResource()::getDefaultTranslatableLocale();
    }

    protected function getHeaderActions(): array
    {
        return [
            LocaleSwitcher::make()->label(__('admin.content_locale')),
            CreateAction::make(),
        ];
    }
}
