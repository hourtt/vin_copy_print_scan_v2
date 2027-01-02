<x-guest-layout :title="__('storefront.confirm_password')" subtitle="">
    <div class="mb-4 text-sm text-gray-600">
        {{ __('storefront.secure_confirm') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-floating-input id="password" type="password" name="password" :label="__('storefront.password')" required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('storefront.confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
