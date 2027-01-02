<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.theme-head')
    @include('partials.language-assets')
    @include("partials.fonts")
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>{{ config('app.name', 'Vin Copy Print Scan') }}</title>

    <!-- Fonts (single provider: Bunny) -->

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Scope the storefront dark palette to this page. --}}
<body class="site-theme font-sans antialiased bg-slate-50 text-slate-900 min-h-screen flex flex-col overflow-x-hidden">
    <div class="theme-canvas min-h-screen bg-gray-100 flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-grow w-full">
            {{ $slot }}
        </main>
    </div>

    <x-phone-number-prompt />

    @stack('scripts')
    {{-- Vercel analytics --}}
    @production
        <script>
            window.va = window.va || function () { (window.vaq = window.vaq || []).push(arguments); };
        </script>
        <script defer src="/_vercel/insights/script.js"></script>
    @endproduction

</body>

</html>