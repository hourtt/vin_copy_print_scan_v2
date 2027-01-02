<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.theme-head')
    @include("partials.fonts")
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Vin Copy Print Scan') }}</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Scope the storefront dark palette to this page. --}}
<body class="site-theme antialiased overflow-x-hidden w-full relative bg-white">
    {{-- NAVIGATION --}}
    @include('layouts.navigation')

    {{-- Cinematic Hero --}}
    @include('components.dashboard.cinematic-hero')

    {{-- POPULAR PRODUCTS --}}
    @if(isset($popular) && $popular->count())
        @include('components.dashboard.product-carousel', [
            'title' => __('storefront.popular_products'),
            'products' => $popular,
            'viewAllRoute' => route('product-catalog.index'),
            'badge' => __('storefront.popular'),
        ])
    @endif

    {{-- NEW ARRIVALS --}}
    @if(isset($newArrivals) && $newArrivals->count())
        @include('components.dashboard.product-grid-section', [
            'title' => __('storefront.new_arrivals'),
            'products' => $newArrivals,
            'viewAllRoute' => route('product-catalog.index'),
            'columns' => 4,
        ])
    @endif

    {{-- HOT SALE --}}
    @if(isset($hotSale) && $hotSale->count())
        @include('components.dashboard.product-carousel', [
            'title' => __('storefront.hot_sale'),
            'products' => $hotSale,
            'viewAllRoute' => route('product-catalog.index'),
            'badge' => __('storefront.sale'),
        ])
    @endif

    {{-- FEATURED PRODUCTS --}}
    @include('components.dashboard.featured-products')

    {{-- FOOTER --}}
    @include('layouts.footer')

</body>

</html>
