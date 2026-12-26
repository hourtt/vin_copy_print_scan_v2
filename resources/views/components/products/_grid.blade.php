@forelse ($products->groupBy($groupBy) as $groupKey => $grouped)
    @php $groupHeading = $grouped->first()->{$headingRelation}->name ?? $headingFallback; @endphp

    <section class="category-section mb-12" data-cat="{{ $groupKey }}">

        {{-- Group Heading --}}
        <div class="flex items-center gap-4 mb-6">
            <h2 class="font-['Kantumruy_Pro',serif] text-2xl font-semibold text-[#27272a] whitespace-nowrap">
                {{ $groupHeading }}
            </h2>
            <div class="flex-1 h-px bg-[#e4e4e7]"></div>
        </div>

        {{-- Product Grid --}}
        <div class="product-grid grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-2 lg:grid-cols-3 lg:gap-6 xl:grid-cols-4"
            id="grid-{{ $groupKey }}">

            @foreach ($grouped as $product)
                @php
                    if (str_starts_with($compatKey, 'spec:')) {
                        $specKey = substr($compatKey, 5);
                        $compatValue = $product->specifications[$specKey] ?? null;
                    } else {
                        $compatValue = $product->{$compatKey} ?? null;
                    }

                    // Sub-label: brand->name or category->name with fallback
                    $subLabel = $product->{$subLabelRelation}->name ?? $subLabelFallback;
                @endphp

                @include('components.product-listing.category-card', [
                    'product' => $product,
                    'subLabel' => $subLabel,
                    'compatValue' => $compatValue,
                    'badgeCase' => $badgeCase,
                ])
            @endforeach
        </div>
    </section>

@empty
                            <div class="text-center py-24 text-[#71717a] col-span-full">
                                <p class="text-lg">{{ $emptyMessage }}</p>
                            </div>
                        @endforelse