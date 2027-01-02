<?php

namespace App\Services\Catalog;

use Illuminate\Support\Facades\Cache;

final class LocalizedCatalogCache
{
    public static function key(string $key, ?string $locale = null): string
    {
        return $key.':localized:'.($locale ?? app()->getLocale());
    }

    public static function forget(string $key): void
    {
        $locales = array_keys(config('app.locales', []));
        $locales[] = app()->getLocale();

        foreach (array_unique($locales) as $locale) {
            Cache::forget(self::key($key, $locale));
        }
    }
}
