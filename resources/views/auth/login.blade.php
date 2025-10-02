<section dir="rtl">
<x-guest-layout>
    <!-- وضعیت سشن -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- نام کاربری یا ایمیل -->
        <div class="mt-4">
            <x-input-label for="login" :value="__('نام کاربری یا ایمیل')" />

            <x-text-input id="login" class="block mt-1 w-full text-right"
                        type="text"
                        name="login"
                        required
                        autofocus
                        autocomplete="username" />

            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>


        <!-- رمز عبور -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('رمز عبور')" />

            <x-text-input id="password" class="block mt-1 w-full text-right"
                            type="password"
                             name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- مرا به خاطر بسپار -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="mr-2 text-sm text-gray-600">{{ __('مرا به خاطر بسپار') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-start mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 ml-3" href="{{ route('password.request') }}">
                    {{ __('رمز عبور خود را فراموش کرده‌اید؟') }}
                </a>
            @endif

            <x-primary-button>
                {{ __('ورود') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
</section>