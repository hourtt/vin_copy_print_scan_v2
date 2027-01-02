<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Support\EditsLocalizedContent;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\StateCasts\KeyValueStateCast;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Support\Arr;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;
use Livewire\Attributes\Locked;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EditProduct extends EditRecord
{
    use EditsLocalizedContent, Translatable {
        EditsLocalizedContent::getUnvalidatedFormState insteadof Translatable;
        EditsLocalizedContent::updatingActiveLocale insteadof Translatable;
    }

    protected static string $resource = ProductResource::class;

    #[Locked]
    public string $savedProductFormFingerprint = '';

    #[Unexposed]
    public function defaultForm(Schema $schema): Schema
    {
        return parent::defaultForm($schema)->live(debounce: 350);
    }

    protected function rememberData(): void
    {
        parent::rememberData();

        $this->savedProductFormFingerprint = $this->productFormFingerprint();
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()
            ->disabled(fn (): bool => ! $this->hasProductFormChanges());
    }

    protected function beforeValidate(): void
    {
        // ProductForm validates the shared title; the fingerprint includes each localized description.
        if (! $this->hasProductFormChanges()) {
            $this->halt(shouldRollbackDatabaseTransaction: true);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResourceUrl('index');
    }

    private function hasProductFormChanges(): bool
    {
        return $this->savedProductFormFingerprint !== $this->productFormFingerprint();
    }

    private function productFormFingerprint(): string
    {
        // Raw state includes relationship selections and does not store pending uploads.
        $rawState = (array) $this->form->getRawState();
        $state = Arr::only($rawState, $this->getRecord()->getFillable());

        foreach (['category_id', 'brand_id', 'price', 'discount_price', 'stock', 'sales_count'] as $field) {
            $value = $state[$field] ?? null;
            $state[$field] = is_numeric($value) ? (string) ($value + 0) : $value;
        }

        if (in_array($state['discount_price'], ['', '0'], true)) {
            $state['discount_price'] = null;
        }

        // Include every locale so switching languages alone is not a change,
        // and pending translations still count after switching away from them.
        $localized = $this->otherLocaleData;
        $localized[$this->activeLocale] = Arr::only($rawState, $this->getTranslatableAttributes());
        foreach ($this->getTranslatableLocales() as $locale) {
            foreach ($this->getTranslatableAttributes() as $field) {
                $state['translations'][$locale][$field] = (string) ($localized[$locale][$field] ?? '');
                unset($state[$field]);
            }
        }

        $state['specifications'] = (new KeyValueStateCast)->get($state['specifications'] ?? null);
        $state['image'] = array_map(
            fn ($file) => $file instanceof TemporaryUploadedFile ? ['upload' => $file->getFilename()] : $file,
            array_values((array) ($state['image'] ?? [])),
        );

        $models = array_map('strval', (array) ($rawState['compatibleModels'] ?? []));
        sort($models, SORT_STRING);
        $state['compatibleModels'] = array_values(array_unique($models));

        ksort($state);

        return hash('sha256', serialize($state));
    }

    protected function getHeaderActions(): array
    {
        return [
            LocaleSwitcher::make()->label(__('admin.content_locale')),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
