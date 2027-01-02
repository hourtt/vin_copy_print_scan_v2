@php
    $isAuth = Auth::check() && Auth::user()?->role === 'customer';
    $user = $isAuth ? Auth::user() : null;
    $homeRoute = route('dashboard');
    $initial = $user ? strtoupper(substr(trim((string) $user->first_name), 0, 1)) : '';
@endphp

<nav x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 w-full bg-white border-b border-[#E5E5E2]">
    <div class="max-w-[1280px] mx-auto px-6 md:px-12 lg:px-16">
        {{-- Make the gap for nav link to avoid when reduce the screen size tack --}}
        <div class="relative flex items-center gap-3 lg:gap-6 h-16 lg:h-[68px]">

            {{-- LEFT: Logo --}}
            <div class="flex-shrink-0">
                <a href="{{ $homeRoute }}" class="flex items-center gap-2.5 group"
                    aria-label="{{ __('interface.home') }}">
                    <img src="{{ asset('images/logo-icon-only.webp') }}"
                        class="h-9 w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                        alt="Vin Copy Print Scan logo" loading="lazy">
                </a>
            </div>

            {{-- CENTER: Desktop nav links (replaced the absolute centering with a flexible column)--}}
            <div class="hidden lg:flex flex-1 min-w-0 items-center justify-center gap-5 xl:gap-8 whitespace-nowrap">
                <a href="{{ $homeRoute }}"
                    class="nav-link text-sm font-medium transition-colors duration-200 font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:text-[#0D0D0B]">
                    {{ __('interface.home') }}
                </a>

                {{-- Products dropdown --}}
                <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                    <button @click="open = !open"
                        class="flex items-center gap-1.5 text-sm font-medium transition-colors duration-200 focus:outline-none font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:text-[#0D0D0B]"
                        :class="{ '!text-[#0D0D0B]': open }">
                        {{ __('interface.products') }}
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': open }"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1" x-cloak
                        class="absolute z-50 top-full left-1/2 -translate-x-1/2 mt-3 w-48 rounded-xl overflow-hidden bg-white border border-[#E5E5E2] shadow-[0_8px_24px_rgba(0,0,0,0.07)]">
                        <div class="flex flex-col gap-1.5">
                            <a href="{{ route('products.printers.index') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm transition-colors duration-150 font-['Kantumruy_Pro',sans-serif] text-[#4A4A48] hover:bg-[#D3D3D3] hover:text-[#0D0D0B] rounded-t-md justify-center">{{
                                __('interface.printers') }}</a>
                            <a href="{{ route('products.toners.index') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm transition-colors duration-150 font-['Kantumruy_Pro',sans-serif] text-[#4A4A48] hover:bg-[#D3D3D3] hover:text-[#0D0D0B] justify-center">{{
                                __('interface.toners') }}</a>
                            <a href="{{ route('products.ink-cartridges.index') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm transition-colors duration-150 font-['Kantumruy_Pro',sans-serif] text-[#4A4A48] hover:bg-[#D3D3D3] hover:text-[#0D0D0B] justify-center">{{
                                __('interface.ink_cartridges') }}</a>
                            <a href="{{ route('products.papers.index') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm transition-colors duration-150 font-['Kantumruy_Pro',sans-serif] text-[#4A4A48] hover:bg-[#D3D3D3] hover:text-[#0D0D0B] justify-center">{{
                                __('interface.papers') }}</a>
                            <a href="{{ route('compatibility.index') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm transition-colors duration-150 font-['Kantumruy_Pro',sans-serif] text-[#2563EB] font-medium hover:bg-[#D3D3D3] rounded-b-md justify-center border-t border-[#F0F0EE]">{{
                                __('interface.find_printer') }}</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('services') }}"
                    class="text-sm font-medium transition-colors duration-200 font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:text-[#0D0D0B]">
                    {{ __('interface.services') }}
                </a>
            </div>

            {{-- Keep one switch in the header so opening the mobile drawer never hides it. --}}
            <div class="ml-auto flex shrink-0 items-center gap-2 sm:gap-4 lg:gap-5">
                <x-theme-switch />
                <x-language-switch />

                @if ($isAuth)
                    {{-- Inquiries icon --}}
                    <a href="{{ route('profile.inquiries.index') }}"
                        class="hidden lg:flex items-center justify-center w-8 h-8 rounded-full transition-colors duration-150 text-[#6B6B6B] hover:text-[#0D0D0B]"
                        aria-label="{{ __('interface.my_inquiries') }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75"
                            stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path
                                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                        </svg>
                    </a>

                    {{-- Account dropdown --}}
                    <div x-data="{ accountOpen: false }" @click.outside="accountOpen = false" class="relative">
                        <button @click="accountOpen = !accountOpen"
                            class="flex items-center justify-center w-8 h-8 rounded-full transition-all duration-150 focus:outline-none overflow-hidden"
                            :class="accountOpen ? 'ring-2 ring-[#305CDE] ring-offset-1' : ''"
                            aria-label="{{ __('interface.account_menu') }}">
                            @if ($user->profile_image)
                                <img src="{{ $user->profile_image_url }}" alt="{{ $user->first_name }}"
                                    class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center bg-[#305CDE] flex-shrink-0">
                                    <span class="text-xs font-bold text-white uppercase">{{ $initial }}</span>
                                </div>
                            @endif
                        </button>

                        <div x-show="accountOpen" x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1" x-cloak
                            class="absolute z-50 right-0 top-full mt-3 w-52 rounded-xl overflow-hidden bg-white border border-[#E5E5E2] shadow-[0_8px_24px_rgba(0,0,0,0.07)]">

                            <div class="px-4 py-3 border-b border-[#F0F0EE] flex items-center gap-3">
                                @if ($user->profile_image)
                                    <img src="{{ $user->profile_image_url }}" alt="{{ $user->first_name }}"
                                        class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                                @else
                                    <div
                                        class="w-8 h-8 rounded-full flex items-center justify-center bg-[#305CDE] flex-shrink-0">
                                        <span class="text-xs font-bold text-white uppercase">{{ $initial }}</span>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold font-['Kantumruy_Pro',sans-serif] text-[#0D0D0B]">
                                        {{ $user->first_name }} {{ $user->last_name }}
                                    </div>
                                    <div
                                        class="text-xs mt-0.5 truncate text-[#9A9A96] font-['Kantumruy_Pro',sans-serif]">
                                        {{ $user->email }}
                                    </div>
                                </div>
                            </div>

                            <div class="py-1.5">
                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center px-4 py-2.5 text-sm transition-colors duration-150 font-['Kantumruy_Pro',sans-serif] text-[#4A4A48] hover:bg-[#D3D3D3] hover:text-[#0D0D0B]">
                                    {{ __('interface.profile') }}
                                </a>
                                <button type="button" onclick="event.preventDefault(); openLogoutModal();"
                                    class="w-full flex items-center px-4 py-2.5 text-sm transition-colors duration-150 font-['Kantumruy_Pro',sans-serif] text-[#C0392B] hover:bg-[#FFF5F5]">
                                    {{ __('interface.logout') }}
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Guest: Sign In + Register --}}
                    <div class="hidden sm:flex items-center gap-4">
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium transition-colors duration-200 font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:text-[#0D0D0B]">
                            {{ __('interface.sign_in') }}
                        </a>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-normal text-white transition-all duration-200 hover:brightness-90 theme-primary bg-[#305CDE] font-['Kantumruy_Pro',sans-serif]">
                            {{ __('interface.get_started') }}
                        </a>
                    </div>
                @endif

                {{-- Hamburger --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="flex lg:hidden items-center justify-center w-9 h-9 rounded-lg transition-colors duration-150 focus:outline-none text-[#0D0D0B]"
                    aria-label="{{ __('interface.toggle_menu') }}">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2" x-cloak class="lg:hidden bg-white border-t border-white">

        <div class="max-w-[1280px] mx-auto px-6 py-4 space-y-1">
            <a href="{{ $homeRoute }}"
                class="block px-3 py-2.5 rounded-lg text-sm font-medium transition-colors font-['Kantumruy_Pro',sans-serif] text-[#0D0D0B]">
                {{ __('interface.home') }}
            </a>

            {{-- Mobile Products Accordion --}}
            <div x-data="{ mOpen: false }">
                <button @click="mOpen = !mOpen"
                    class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition-colors font-['Kantumruy_Pro',sans-serif] text-[#0D0D0B]">
                    {{ __('interface.products') }}
                    <svg class="w-4 h-4 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': mOpen }"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="mOpen" x-cloak class="pl-5 pt-1 space-y-0.5">
                    <a href="{{ route('products.printers.index') }}"
                        class="block px-3 py-2 rounded-lg text-sm transition-colors font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:bg-[#ECEAE6] hover:text-[#0D0D0B]">{{
                        __('interface.printers') }}</a>
                    <a href="{{ route('products.toners.index') }}"
                        class="block px-3 py-2 rounded-lg text-sm transition-colors font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:bg-[#ECEAE6] hover:text-[#0D0D0B]">{{
                        __('interface.toners') }}</a>
                    <a href="{{ route('products.ink-cartridges.index') }}"
                        class="block px-3 py-2 rounded-lg text-sm transition-colors font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:bg-[#ECEAE6] hover:text-[#0D0D0B]">{{
                        __('interface.ink_cartridges') }}</a>
                    <a href="{{ route('products.papers.index') }}"
                        class="block px-3 py-2 rounded-lg text-sm transition-colors font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:bg-[#ECEAE6] hover:text-[#0D0D0B]">{{
                        __('interface.papers') }}</a>
                </div>
            </div>

            <a href="{{ route('compatibility.index') }}"
                class="block px-3 py-2.5 rounded-lg text-sm font-medium transition-colors font-['Kantumruy_Pro',sans-serif] text-[#2563EB]">{{
                __('interface.find_printer') }}</a>
            <a href="{{ route('services') }}"
                class="block px-3 py-2.5 rounded-lg text-sm font-medium transition-colors font-['Kantumruy_Pro',sans-serif] text-[#0D0D0B]">
                {{ __('interface.services') }}
            </a>
            <a href="{{ route('product-catalog.index') }}"
                class="block px-3 py-2.5 rounded-lg text-sm font-medium transition-colors font-['Kantumruy_Pro',sans-serif] text-[#0D0D0B]">
                {{ __('interface.catalog') }}
            </a>
        </div>

        <div class="max-w-[1280px] mx-auto px-6 pb-5 pt-3 border-t border-[#E5E5E2]">
            @if ($isAuth)
                <div class="flex items-center gap-3 mb-3 pt-3">
                    @if ($user->profile_image)
                        <img src="{{ $user->profile_image_url }}" alt="{{ $user->first_name }}"
                            class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                    @else
                        <div class="w-8 h-8 rounded-full flex items-center justify-center bg-[#305CDE] flex-shrink-0">
                            <span class="text-xs font-bold text-white uppercase">{{ $initial }}</span>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="text-sm font-semibold font-['Kantumruy_Pro',sans-serif] text-[#0D0D0B]">
                            {{ $user->first_name }} {{ $user->last_name }}
                        </div>
                        <div class="text-xs truncate text-[#9A9A96] font-['Kantumruy_Pro',sans-serif]">
                            {{ $user->email }}
                        </div>
                    </div>
                </div>

                <div class="space-y-0.5">
                    <a href="{{ route('profile.inquiries.index') }}"
                        class="block px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:bg-[#ECEAE6] hover:text-[#0D0D0B]">
                        {{ __('interface.my_inquiries') }}
                    </a>
                    <a href="{{ route('profile.edit') }}"
                        class="block px-3 py-2.5 rounded-lg text-sm transition-colors font-['Kantumruy_Pro',sans-serif] text-[#6B6B6B] hover:bg-[#ECEAE6] hover:text-[#0D0D0B]">
                        {{ __('interface.profile') }}
                    </a>
                    <button type="button" onclick="event.preventDefault(); openLogoutModal();"
                        class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition-colors font-['Kantumruy_Pro',sans-serif] text-[#C0392B] hover:bg-[#FFF5F5]">
                        {{ __('interface.logout') }}
                    </button>
                </div>
            @else
                <div class="flex items-center gap-3 pt-3">
                    <a href="{{ route('login') }}"
                        class="flex-1 text-center px-4 py-2.5 rounded-lg text-sm font-medium border transition-colors font-['Kantumruy_Pro',sans-serif] text-[#0D0D0B] border-[#DDDDD8] hover:bg-[#ECEAE6]">
                        {{ __('interface.sign_in') }}
                    </a>
                    <a href="{{ route('register') }}"
                        class="flex-1 text-center px-4 py-2.5 rounded-lg text-sm font-semibold text-white transition-all hover:brightness-90 theme-primary bg-[#305CDE] font-['Kantumruy_Pro',sans-serif]">
                        {{ __('interface.get_started') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</nav>

@include('components.logout-modal')