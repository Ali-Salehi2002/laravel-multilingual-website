<section dir="rtl">
<x-guest-layout>
    <!-- وضعیت سشن -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- آدرس ایمیل -->
        <div>
            <x-input-label for="email" :value="__('ایمیل')" />
            <x-text-input id="email" class="block mt-1 w-full text-right" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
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
@php
$topLevelPermissions = \App\Models\Permission::whereNull('parent_id')->get();
@endphp

<style>
    .dashboard-box {
        background-color: #0d6efd; /* Primary color */
        color: #fff;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        font-weight: 500;
        cursor: pointer;
        transition: transform 0.2s, background-color 0.2s;
        text-decoration: none;
        display: block;
    }

    .dashboard-box:hover {
        background-color: #0b5ed7;
        transform: translateY(-5px);
    }

    /* Make grid gap */
    .dashboard-row {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    /* Each box takes 1/3 of row on large screens, adjusts on smaller */
    .dashboard-col {
        flex: 1 1 calc(33.333% - 15px);
        min-width: 120px; /* Ensure small screens still show properly */
    }

    /* RTL text center */
    [dir="rtl"] .dashboard-box {
        text-align: center;
    }
</style>

<div class="dashboard-row">
    @foreach($topLevelPermissions as $permission)
        <div class="dashboard-col">
            <a href="" class="dashboard-box">
                {{ $permission->label }}
            </a>
        </div>
    @endforeach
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