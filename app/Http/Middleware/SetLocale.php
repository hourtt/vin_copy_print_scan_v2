<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', 'en');
        $locale = is_string($locale) && array_key_exists($locale, config('app.locales')) ? $locale : 'en';
        $request->session()->put('locale', $locale);
        App::setLocale($locale);

        $response = $next($request);

        // Authentication logout invalidates the session; retain the language choice.
        if (! $request->session()->has('locale')) {
            $request->session()->put('locale', $locale);
        }

        return $response;
    }
}
