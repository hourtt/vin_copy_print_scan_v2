<button type="button"
    onclick="document.getElementById('mobile-filter-sheet').classList.remove('translate-y-full'); document.getElementById('mobile-filter-overlay').classList.remove('opacity-0', 'pointer-events-none'); document.body.style.overflow = 'hidden';"
    class="bg-[#212529] text-white px-6 py-3 rounded-full shadow-2xl font-medium flex items-center gap-2 border border-white/20">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
        </path>
    </svg>
    {{ __('storefront.filters') }}
</button>