<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.theme-head')
    @include("partials.fonts")
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('storefront.compatible_supplies', ['printer' => $printerModel->full_name ?: $printerModel->model_name]) }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
</head>

{{-- Scope the storefront dark palette to this page. --}}
<body class="site-theme antialiased bg-white text-[#27272a] overflow-x-hidden min-h-screen flex flex-col">
    @include('layouts.navigation')

    <div class="max-w-[1280px] w-full mx-auto px-6 pt-8">
        <x-breadcrumb :items="$items" />
    </div>

    <header class="pt-6 pb-10 px-6 max-w-[1280px] w-full mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-8 border-b border-[#e4e4e7]">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] mb-3">
                    {{ __('storefront.compatible_supplies', ['printer' => $printerModel->brand?->name ?? __('storefront.printer')]) }}
                </span>
                <h1 class="font-['Kantumruy_Pro',sans-serif] text-3xl sm:text-4xl font-semibold text-[#27272a]">
                    {{ $printerModel->full_name ?: $printerModel->model_name }}
                </h1>
                <p class="mt-2 text-sm sm:text-base text-[#71717a]">
                    {{ trans_choice('storefront.compatible_count', $compatibleProducts->count()) }}
                </p>
            </div>

            <a href="{{ route('compatibility.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium border border-[#e4e4e7] text-[#27272a] hover:bg-[#fafafa] transition-colors shrink-0">
                ← Choose Another Printer
            </a>
        </div>
    </header>

    <main class="max-w-[1280px] w-full mx-auto px-6 pb-20 flex-1">
        @if ($groupedProducts->isEmpty())
            <div class="text-center py-20 px-6 bg-[#fafafa] rounded-2xl border border-[#e4e4e7]">
                <p class="text-lg font-medium text-[#27272a]">{{ __('storefront.no_compatible_supplies') }}</p>
                <p class="text-sm text-[#71717a] mt-2">{{ __('storefront.browse_catalog_contact') }}</p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('product-catalog.index') }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white theme-primary bg-[#2563EB] hover:brightness-95 transition-all">
                        {{ __('storefront.browse_catalog') }}
                    </a>
                    <a href="{{ route('compatibility.index') }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold text-[#27272a] bg-white border border-[#e4e4e7] hover:bg-gray-50 transition-all">
                        {{ __('storefront.back_to_models') }}
                    </a>
                </div>
            </div>
        @else
            <div class="space-y-12">
                @foreach ($groupedProducts as $categoryName => $products)
                    <section>
                        <div class="flex items-center gap-4 mb-6">
                            <h2 class="font-['Kantumruy_Pro',sans-serif] text-2xl font-semibold text-[#27272a] whitespace-nowrap">
                                {{ $categoryName }}
                            </h2>
                            <div class="flex-1 h-px bg-[#e4e4e7]"></div>
                        </div>

                        @include('components.product-listing.product-grid', ['products' => $products])
                    </section>
                @endforeach
            </div>
        @endif
    </main>

    @include('layouts.footer')
</body>

</html>
