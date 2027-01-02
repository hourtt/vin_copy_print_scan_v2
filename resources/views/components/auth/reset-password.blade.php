<x-guest-layout :title="__('storefront.reset_password')" subtitle="">
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-floating-input id="email" type="email" name="email" label="{{ __('storefront.email') }}" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-floating-input id="password" type="password" name="password" label="{{ __('storefront.password') }}" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-floating-input id="password_confirmation" type="password" name="password_confirmation" label="{{ __('storefront.confirm_password') }}" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('storefront.reset_password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
