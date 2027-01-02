<?php

namespace App\Filament\Support;

use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;

trait CreatesEnglishContent
{
    use EditsLocalizedContent {
        EditsLocalizedContent::validateEnglishName as protected;
        EditsLocalizedContent::getUnvalidatedFormState as protected;
        EditsLocalizedContent::updatingActiveLocale as protected updateLocalizedLocale;
    }

    public function mountTranslatable(): void
    {
        $this->activeLocale = 'en';
    }

    protected function getHeaderActions(): array
    {
        return [LocaleSwitcher::make()->label(__('admin.content_locale'))];
    }

    public function updatingActiveLocale(?string $locale = null): void
    {
        $this->updateLocalizedLocale($locale);
    }

    public function updatedActiveLocale(): void
    {
        if (blank($this->oldActiveLocale)) {
            return;
        }

        $attributes = $this->getTranslatableAttributes();
        $this->otherLocaleData[$this->oldActiveLocale] = Arr::only($this->getUnvalidatedFormState(), $attributes);
        $this->fillTranslatableFormState([
            ...array_fill_keys($attributes, null),
            ...($this->otherLocaleData[$this->activeLocale] ?? []),
        ]);
        unset($this->otherLocaleData[$this->activeLocale]);
    }

    protected function getUnvalidatedFormState(bool $shouldCallHooksBefore = true): array
    {
        return Arr::only((array) $this->form->getRawState(), $this->getTranslatableAttributes());
    }

    protected function beforeValidate(): void
    {
        $this->validateEnglishName();
    }

    protected function validateEnglishName(): void
    {
        $englishName = $this->activeLocale === 'en'
            ? ($this->data['name'] ?? null)
            : ($this->otherLocaleData['en']['name'] ?? null);

        if (blank($englishName)) {
            throw ValidationException::withMessages(['data.name' => __('admin.english_name_required')]);
        }
    }
}
