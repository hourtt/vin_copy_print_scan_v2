<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-10">
        <div class="mb-8">
            <h1 class="font-serif text-2xl font-semibold text-[#0D0D0B]">{{ __('storefront.my_inquiries') }}</h1>
            <p class="mt-1 text-sm text-[#6B6B6B]">{{ __('storefront.inquiries_description') }}</p>
        </div>

        @if($inquiries->isEmpty())
            <div class="bg-white rounded-2xl border border-[#E5E5E2] p-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-[#2563EB]/10 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-[#2563EB]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <p class="text-[#6B6B6B] font-medium">{{ __('storefront.no_inquiries') }}</p>
                <p class="text-sm text-[#9A9A96] mt-1">{{ __('storefront.inquiries_empty_help') }}</p>
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 rounded-xl text-sm font-semibold text-white theme-primary bg-[#2563EB] hover:brightness-95 transition-all">
                    {{ __('storefront.browse_products') }}
                </a>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-[#E5E5E2] overflow-hidden shadow-sm">
                <table class="w-full text-sm">
                    <thead class="bg-[#fafaf9] border-b border-[#E5E5E2]">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#6B6B6B] uppercase tracking-wide">{{ __('storefront.product') }}</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#6B6B6B] uppercase tracking-wide">{{ __('storefront.price') }}</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#6B6B6B] uppercase tracking-wide">{{ __('storefront.language') }}</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#6B6B6B] uppercase tracking-wide">{{ __('storefront.date') }}</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#6B6B6B] uppercase tracking-wide">{{ __('storefront.action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0F0EE]">
                        @foreach($inquiries as $inquiry)
                            <tr class="hover:bg-[#fafaf9] transition-colors">
                                <td class="px-5 py-4">
                                    <span class="font-medium text-[#27272a] line-clamp-1">{{ $inquiry->product_name_snapshot }}</span>
                                </td>
                                <td class="px-5 py-4 text-[#27272a]">
                                    ${{ number_format($inquiry->product_price_snapshot, 2) }}
                                </td>
                                <td class="px-5 py-4">
                                    @php
                                        $langLabel = match($inquiry->language) {
                                            'km' => '🇰🇭 ' . __('storefront.khmer'),
                                            'zh' => '🇨🇳 ' . __('storefront.chinese'),
                                            default => '🇺🇸 ' . __('storefront.english'),
                                        };
                                    @endphp
                                    <span class="text-xs text-[#6B6B6B]">{{ $langLabel }}</span>
                                </td>
                                <td class="px-5 py-4 text-[#9A9A96] text-xs whitespace-nowrap">
                                    {{ $inquiry->created_at->diffForHumans() }}
                                </td>
                                <td class="px-5 py-4">
                                    @if($inquiry->product && ! $inquiry->product->trashed())
                                        <a href="{{ route('products.show', $inquiry->product) }}"
                                           class="text-xs font-medium text-[#2563EB] hover:underline">
                                            {{ __('storefront.view_arrow') }}
                                        </a>
                                    @elseif($inquiry->product?->category)
                                        <a href="{{ route('products.category.index', $inquiry->product->category->slug) }}"
                                           class="text-xs font-medium text-[#2563EB] hover:underline">
                                            {{ __('storefront.browse_category') }}
                                        </a>
                                    @else
                                        <span class="text-xs text-[#9A9A96]">{{ __('storefront.product_removed') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($inquiries->hasPages())
                    <div class="px-5 py-4 border-t border-[#E5E5E2]">
                        {{ $inquiries->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>

