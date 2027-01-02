<?php

namespace App\Filament\Support;

use Illuminate\Validation\ValidationException;

trait CreatesEnglishContent
{
    public function mountTranslatable(): void
    {
        $this->activeLocale = 'en';
    }

    public function getTranslatableLocales(): array
    {
        return ['en'];
    }

    public function updatingActiveLocale(?string $locale = null): void
    {
        if ($locale !== 'en') {
            throw ValidationException::withMessages(['data.name' => __('admin.english_creation')]);
        }
    }
}
