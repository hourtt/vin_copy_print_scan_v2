<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    @include('partials.theme-head')
    @include("partials.fonts")
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('storefront.services') }} — {{ config('app.name', 'Vin Copy Print Scan') }}</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Apply the storefront palette and the Services-specific contrast rules. --}}
<body class="site-theme services-page">

    {{-- Navigation --}}
    @include('layouts.navigation')

    {{-- PAGE HERO  --}}
    @include('components.services.page-hero')

    {{-- QUICK NAV --}}
    @include('components.services.quick-nav')

    {{-- PRODUCTS WE SELL --}}
    @include('components.services.product-we-sell')

    {{-- IN-STORE SERVICES --}}
    @include('components.services.in-store-services')

    {{-- VISIT US / LOCATION --}}
    @include('components.services.visit-us')

    {{-- WHY CHOOSE US --}}
    @include('components.services.why-choose-us')

    {{-- HOW IT WORKS / ORDERING PROCESS --}}
    @include('components.services.how-it-works')

    {{-- FAQ --}}
    @include('components.services.faq')
</body>

</html>
