@if (isset($featured) && $featured->count())
    <section class="bg-[#f8f9fa] py-16 px-4 md:px-8">
        <div class="max-w-[1280px] mx-auto">
            {{-- Section Header --}}
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-sans text-2xl font-semibold text-[#1a1a2e]">{{ __('storefront.featured_products') }}</h2>
                <a href="{{ route('products.printers.index') }}"
                    class="text-blue-600 font-semibold text-sm no-underline hover:text-blue-800 transition-colors">
                    {{ __('storefront.view_all_arrow') }}
                </a>
            </div>

            {{-- Grid --}}
            <div class="grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($featured as $product)
                    <x-product-card :product="$product" showBadge="Featured" />
                @endforeach
            </div>
        </div>
    </section>
@endif
