<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.theme-head')
    @include("partials.fonts")
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} | {{ config('app.name', 'Vin Copy Print Scan') }}</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Scope the storefront dark palette to this page. --}}
<body class="site-theme antialiased overflow-x-hidden w-full relative bg-white">
    {{-- NAVIGATION --}}
    @include('layouts.navigation')

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        {{-- BACK BUTTON --}}
        <div class="mb-6">
            <a href="{{ url()->previous() }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-[#2563EB] transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('storefront.back') }}
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
            {{-- IMAGE GALLERY --}}
            <div class="flex flex-col gap-4">
                <div class="theme-media aspect-[4/3] bg-[#fafafa] rounded-2xl overflow-hidden border border-[#e4e4e7] flex items-center justify-center relative">
                    @if ($product->image_url)
                        <img src="{{ $product->image_url ?? asset('images/placeholder-product.jpg')}}" alt="{{ $product->name }}"
                            decoding="async" width="800" height="600"
                            class="w-full h-full object-cover">
                    @else
                        <span class="text-gray-400">{{ __('storefront.no_image') }}</span>
                    @endif

                    {{-- Badges --}}
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if ($product->is_on_sale)
                            <span class="text-xs font-bold uppercase tracking-wide px-2.5 py-1 rounded-lg bg-red-600 text-white">{{ __('storefront.sale') }}</span>
                        @endif
                    </div>
                    
                    @php
                        $stock = $product->stock_status;
                    @endphp
                    <span class="absolute top-4 right-4 text-xs font-semibold capitalize tracking-wide px-2.5 py-1 rounded-lg {{ $stock['badgeBg'] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $stock['label'] }}
                    </span>
                </div>
            </div>

            {{-- PRODUCT DETAILS --}}
            <div class="flex flex-col">
                <div class="mb-2">
                    <span class="text-sm capitalize tracking-wide text-[#3f3f46]">
                        {{$product->category?->name}} / {{ $product->brand?->name ?? __('storefront.unknown')}}
                    </span>
                </div>
                
                <h1 class="font-['Kantumruy_Pro',serif] text-2xl sm:text-3xl lg:text-4xl font-semibold text-[#27272a] leading-tight mb-4">
                    {{ $product->name }}
                </h1>

                <div class="flex items-end gap-3 mb-6">
                    <span class="text-3xl font-bold text-[#27272a]">${{ number_format($product->effective_price, 2) }}</span>
                    @if ($product->is_on_sale)
                        <span class="text-lg text-[#a1a1aa] line-through mb-1">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>

                <div class="prose prose-sm sm:prose-base text-gray-600 mb-8 max-w-none">
                    {!! nl2br(e($product->description)) !!}
                </div>

                {{-- SPECS / COMPATIBILITY --}}
                @if(($product->specifications && count($product->specifications) > 0) || $product->compatibleModels->count() > 0)
                    <div class="mb-8 p-5 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="text-sm font-bold text-gray-900 capitalize tracking-wider mb-4">{{ __('storefront.specifications') }}</h3>
                        <dl class="space-y-3 text-sm">
                            @if($product->specifications)
                                @foreach($product->specifications as $key => $val)
                                    <div class="grid grid-cols-3 gap-4">
                                        <dt class="font-medium text-gray-500 capitalize">{{ $key }}</dt>
                                        <dd class="col-span-2 text-gray-900">{{ is_array($val) ? implode(', ', $val) : $val }}</dd>
                                    </div>
                                @endforeach
                            @endif

                            @if($product->compatibleModels->count() > 0)
                                <div class="grid grid-cols-3 gap-4 mt-3 pt-3 border-t border-gray-200">
                                    <dt class="font-medium text-gray-500">{{ __('storefront.compatible_with') }}</dt>
                                    <dd class="col-span-2 flex flex-wrap gap-1.5">
                                        @foreach($product->compatibleModels as $model)
                                            <a href="{{ route('compatibility.show', $model) }}"
                                               class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-white border border-gray-200 text-gray-800 hover:border-[#2563EB] hover:text-[#2563EB] transition-colors">
                                                {{ $model->full_name ?: $model->name }}
                                            </a>
                                        @endforeach
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                @endif

                {{-- ACTION --}}
                <div class="mt-auto pt-6 border-t border-gray-200">
                    <div class="w-full sm:w-auto">
                        <x-inquire-button :product="$product" :isAvailable="$stock['isAvailable']" class="w-full sm:w-auto py-3 text-base" />
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    @include('layouts.footer')

    <x-phone-number-prompt />
</body>

</html>
