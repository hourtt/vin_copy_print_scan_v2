@if (auth()->user()?->hasPassword())
    <div id="password-settings"
        class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8 overflow-hidden"
        x-data="{
            editing: @js($errors->updatePassword->any()),
            saved: @js(session('status') === 'password-updated'),
        }">
        <h3 class="px-6 py-4 border-b border-gray-200 text-lg font-semibold text-gray-900 bg-gray-50/50">
            {{ __('storefront.password') }}
        </h3>

        <div class="px-6 py-5 flex flex-col md:flex-row gap-4">
            <div class="md:w-1/3">
                <div class="text-sm font-medium text-gray-700">{{ __('storefront.update_password') }}</div>
                <p class="mt-1 text-xs text-gray-500">
                    {{ __('storefront.secure_password_help') }}
                </p>
            </div>

            <div class="flex-1 text-sm text-gray-900 w-full">
                {{-- Success message --}}
                <div x-show="saved && !editing" x-transition
                    class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ __('storefront.password_updated') }}
                </div>

                {{-- Display slot --}}
                <div x-show="!editing" class="flex justify-between items-start w-full">
                    <div>
                        <div class="mt-1 tracking-widest text-gray-700">••••••••••••</div>
                        <a href="{{ route('password.request') }}"
                            class="inline-block mt-2 text-xs font-medium text-indigo-600 hover:text-indigo-700 underline">
                            {{ __('storefront.forgot_current_password') }}
                        </a>
                    </div>
                    <button type="button"
                        @click="editing = true; saved = false"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition-colors mt-1">
                        {{ __('storefront.change') }}
                    </button>
                </div>

                {{-- Editor form --}}
                <form x-show="editing" x-transition method="POST" action="{{ route('password.update') }}"
                    class="flex flex-col gap-4 w-full sm:max-w-md" @if (! $errors->updatePassword->any()) style="display: none;" @endif>
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-medium text-gray-700" for="update_password_current_password">
                            {{ __('storefront.current_password') }}
                        </label>
                        <input id="update_password_current_password" name="current_password" type="password"
                            autocomplete="current-password" required
                            @class([
                                'w-full px-3 py-2 border rounded-md text-sm transition-colors',
                                'border-red-500 focus:ring-red-500 focus:border-red-500 focus:ring-2' => $errors->updatePassword->has('current_password'),
                                'border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500' => ! $errors->updatePassword->has('current_password'),
                            ])>
                        @if ($errors->updatePassword->has('current_password'))
                            <p class="text-xs text-red-500 mt-1">
                                {{ $errors->updatePassword->first('current_password') }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-medium text-gray-700" for="update_password_password">
                            {{ __('storefront.new_password') }}
                        </label>
                        <input id="update_password_password" name="password" type="password"
                            autocomplete="new-password" required
                            @class([
                                'w-full px-3 py-2 border rounded-md text-sm transition-colors',
                                'border-red-500 focus:ring-red-500 focus:border-red-500 focus:ring-2' => $errors->updatePassword->has('password'),
                                'border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500' => ! $errors->updatePassword->has('password'),
                            ])>
                        @if ($errors->updatePassword->has('password'))
                            <p class="text-xs text-red-500 mt-1">
                                {{ $errors->updatePassword->first('password') }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-medium text-gray-700" for="update_password_password_confirmation">
                            {{ __('storefront.confirm_new_password') }}
                        </label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" required
                            @class([
                                'w-full px-3 py-2 border rounded-md text-sm transition-colors',
                                'border-red-500 focus:ring-red-500 focus:border-red-500 focus:ring-2' => $errors->updatePassword->has('password_confirmation'),
                                'border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500' => ! $errors->updatePassword->has('password_confirmation'),
                            ])>
                        @if ($errors->updatePassword->has('password_confirmation'))
                            <p class="text-xs text-red-500 mt-1">
                                {{ $errors->updatePassword->first('password_confirmation') }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 mt-2">
                        <div class="flex items-center gap-3">
                            <button type="submit"
                                class="px-4 py-2 theme-primary bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition-colors">
                                {{ __('storefront.save_password') }}
                            </button>
                            <button type="button" @click="editing = false"
                                class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50 transition-colors">
                                {{ __('storefront.cancel') }}
                            </button>
                        </div>

                        <a href="{{ route('password.request') }}"
                            class="text-xs font-medium text-indigo-600 hover:text-indigo-700 underline">
                            {{ __('storefront.forgot_current_password') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
