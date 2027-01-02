<x-guest-layout :title="__('storefront.forgot_password')" subtitle="">
    <div class="mb-4 text-sm text-gray-600">
        {{ __('storefront.forgot_password_help') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-floating-input id="email" type="email" name="email" label="{{ __('storefront.email') }}" value="{{ old('email') }}" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('storefront.email_reset_link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
