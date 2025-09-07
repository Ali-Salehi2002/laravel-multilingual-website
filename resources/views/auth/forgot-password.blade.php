<section dir="rtl">
<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 text-right leading-6">
        {{ __('رمز عبور خود را فراموش کرده‌اید؟ مشکلی نیست. فقط ایمیل خود را وارد کنید تا لینک بازنشانی رمز عبور برایتان ارسال شود و بتوانید یک رمز جدید انتخاب کنید.') }}
    </div>

    <!-- وضعیت سشن -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- آدرس ایمیل -->
        <div>
            <x-input-label for="email" :value="__('ایمیل')" />
            <x-text-input id="email" class="block mt-1 w-full text-right" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-start mt-4">
            <x-primary-button>
                {{ __('ارسال لینک بازنشانی رمز عبور') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
</section>