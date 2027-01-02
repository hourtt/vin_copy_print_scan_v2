@if (request()->routeIs('login', 'register'))
    <img src="{{ asset('images/logo-horizontal-layout.webp') }}" 
         alt="{{ __('storefront.logo') }}"
         class="h-20 w-auto" loading="lazy">
@else
    <img src="{{ asset('images/logo-icon-only.webp') }}" 
         alt="{{ __('storefront.logo') }}"
         class="h-10 w-20 object-contain" loading="lazy">
@endif