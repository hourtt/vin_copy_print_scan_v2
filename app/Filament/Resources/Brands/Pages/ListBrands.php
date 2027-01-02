<?php

namespace App\Filament\Resources\Brands\Pages;

use App\Filament\Resources\Brands\BrandResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\ListRecords\Concerns\Translatable;

class ListBrands extends ListRecords
{
    use Translatable;

    protected static string $resource = BrandResource::class;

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
