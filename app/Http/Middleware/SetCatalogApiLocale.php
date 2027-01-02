<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetCatalogApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query('locale');
        $previous = App::getLocale();

        if ($locale === null || $locale === '') {
            return $next($request);
        }

        if (! is_string($locale) || ! array_key_exists($locale, config('app.locales', []))) {
            return response()->json([
                'message' => 'The locale parameter is invalid.',
                'errors' => ['locale' => ['The selected locale is invalid.']],
            ], 422);
        }

        if ($locale === $previous) {
            return $next($request);
        }

        try {
            App::setLocale($locale);

            return $next($request);
        } finally {
            App::setLocale($previous);
        }
    }
}
