<?php

namespace App\Filament\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

trait EditsLocalizedContent
{
    public function updatingActiveLocale(?string $locale = null): void
    {
        if (! in_array($locale, $this->getTranslatableLocales(), true)) {
            throw ValidationException::withMessages(['activeLocale' => __('validation.in', ['attribute' => __('admin.content_locale')])]);
        }

        $this->oldActiveLocale = $this->activeLocale;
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

        Validator::make(
            ['data' => ['name' => $englishName]],
            ['data.name' => ['required', 'string']],
            ['data.name.required' => __('admin.english_name_required')],
        )->validate();
    }

    protected function getUnvalidatedFormState(bool $shouldCallHooksBefore = true): array
    {
        // Catalog translation fields are plain text. Switching locale must not
        // dehydrate uploads or touch any other shared fields or relationships.
        return Arr::only((array) $this->form->getRawState(), $this->getTranslatableAttributes());
    }
}
