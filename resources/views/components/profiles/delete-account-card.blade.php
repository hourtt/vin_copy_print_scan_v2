<div id="delete-account"
    class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8 overflow-hidden"
    x-data="{ confirmingDeletion: @js($errors->userDeletion->any()) }">
    <h3 class="px-6 py-4 border-b border-gray-200 text-lg font-semibold text-gray-900 bg-gray-50/50">
        {{ __('Delete Account') }}
    </h3>

    <div class="px-6 py-5 flex flex-col md:flex-row gap-4">
        <div class="md:w-1/3">
            <div class="text-sm font-medium text-gray-700">{{ __('Permanent Deletion') }}</div>
            <p class="mt-1 text-xs text-gray-500">
                {{ __('Once your account is deleted, all of its data will be permanently removed.') }}
            </p>
        </div>

        <div class="flex-1 text-sm text-gray-900 w-full">
            <div x-show="!confirmingDeletion" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-sm text-gray-600">
                    {{ __('This action cannot be undone. Please back up any information you wish to keep.') }}
                </p>
                <button type="button" @click="confirmingDeletion = true"
                    class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition-colors shrink-0">
                    {{ __('Delete Account') }}
                </button>
            </div>

            <form x-show="confirmingDeletion" x-transition method="POST" action="{{ route('profile.destroy') }}"
                class="flex flex-col gap-4 w-full sm:max-w-md" @if (! $errors->userDeletion->any()) style="display: none;" @endif>
                @csrf
                @method('DELETE')

                @if (auth()->user()?->hasPassword())
                    <p class="text-sm text-gray-600">
                        {{ __('Please enter your current password to confirm you would like to permanently delete your account.') }}
                    </p>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-medium text-gray-700" for="delete_account_password">
                            {{ __('Password') }}
                        </label>
                        <input id="delete_account_password" name="password" type="password"
                            autocomplete="current-password" required
                            @class([
                                'w-full px-3 py-2 border rounded-md text-sm transition-colors',
                                'border-red-500 focus:ring-red-500 focus:border-red-500 focus:ring-2' => $errors->userDeletion->has('password'),
                                'border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500' => ! $errors->userDeletion->has('password'),
                            ])>
                        @if ($errors->userDeletion->has('password'))
                            <p class="text-xs text-red-500 mt-1">
                                {{ $errors->userDeletion->first('password') }}
                            </p>
                        @endif
                    </div>
                @else
                    <p class="text-sm text-gray-600">
                        {{ __('Your account signs in via Google or GitHub. Enter your account email address (:email) to confirm permanent deletion.', ['email' => auth()->user()?->email]) }}
                    </p>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-medium text-gray-700" for="delete_account_confirm_email">
                            {{ __('Confirm Email Address') }}
                        </label>
                        <input id="delete_account_confirm_email" name="confirm_email" type="email"
                            value="{{ old('confirm_email') }}"
                            placeholder="{{ auth()->user()?->email }}"
                            autocomplete="email" required
                            @class([
                                'w-full px-3 py-2 border rounded-md text-sm transition-colors',
                                'border-red-500 focus:ring-red-500 focus:border-red-500 focus:ring-2' => $errors->userDeletion->has('confirm_email'),
                                'border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500' => ! $errors->userDeletion->has('confirm_email'),
                            ])>
                        @if ($errors->userDeletion->has('confirm_email'))
                            <p class="text-xs text-red-500 mt-1">
                                {{ $errors->userDeletion->first('confirm_email') }}
                            </p>
                        @endif
                    </div>
                @endif

                <div class="flex items-center gap-3 mt-1">
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition-colors">
                        {{ __('Confirm Deletion') }}
                    </button>
                    <button type="button" @click="confirmingDeletion = false"
                        class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
