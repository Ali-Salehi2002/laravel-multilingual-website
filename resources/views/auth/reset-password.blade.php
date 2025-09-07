<section dir="rtl">
<x-guest-layout dir="rtl">
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- توکن بازنشانی رمز عبور -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- آدرس ایمیل -->
        <div>
            <x-input-label for="email" :value="__('ایمیل')" />
            <x-text-input id="email" class="block mt-1 w-full text-right" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- رمز عبور -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('رمز عبور')" />
            <x-text-input id="password" class="block mt-1 w-full text-right" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- تایید رمز عبور -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('تایید رمز عبور')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full text-right"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-start mt-4">
            <x-primary-button>
                {{ __('بازنشانی رمز عبور') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
</section>