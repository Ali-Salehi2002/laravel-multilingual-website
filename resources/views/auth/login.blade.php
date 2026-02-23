@extends('layouts.app')

@section('content')
<div dir="rtl" class="min-h-[80vh] flex items-center justify-center px-4 py-16 bg-[#e0e1dd]">

    <div class="w-full max-w-md">

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-md border border-[#778da9]/15 overflow-hidden">

            {{-- Card header --}}
            <div class="bg-[#1b263b] px-8 py-7 text-center">
                <img src="/img/icon/prss-light.png"
                     alt="پیشرو راه صنعت ساحل"
                     class="h-10 w-auto object-contain mx-auto mb-4">
                <h1 class="text-lg font-bold text-[#e0e1dd]">ورود به حساب کاربری</h1>
                <p class="text-[#778da9] text-xs mt-1">خوش آمدید، لطفاً وارد شوید</p>
            </div>

            {{-- Form --}}
            <div class="px-8 py-8">

                {{-- Session status --}}
                @if(session('status'))
                    <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm text-right">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Username / Email --}}
                    <div class="space-y-1.5">
                        <label for="login" class="block text-sm font-medium text-[#1b263b]">
                            نام کاربری یا ایمیل
                        </label>
                        <input id="login"
                               type="text"
                               name="login"
                               value="{{ old('login') }}"
                               required
                               autofocus
                               autocomplete="username"
                               class="w-full px-4 py-2.5 rounded-lg text-sm text-right
                                      bg-[#e0e1dd]/50 border border-[#778da9]/30
                                      text-[#1b263b] placeholder-[#778da9]
                                      focus:outline-none focus:border-[#415a77] focus:ring-2 focus:ring-[#415a77]/20
                                      transition-colors"
                               placeholder="نام کاربری یا ایمیل خود را وارد کنید">
                        @error('login')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-medium text-[#1b263b]">
                            رمز عبور
                        </label>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               class="w-full px-4 py-2.5 rounded-lg text-sm text-right
                                      bg-[#e0e1dd]/50 border border-[#778da9]/30
                                      text-[#1b263b] placeholder-[#778da9]
                                      focus:outline-none focus:border-[#415a77] focus:ring-2 focus:ring-[#415a77]/20
                                      transition-colors"
                               placeholder="رمز عبور خود را وارد کنید">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember me + Forgot password --}}
                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="w-4 h-4 rounded border-[#778da9]/40
                                          text-[#415a77] focus:ring-[#415a77]/30">
                            <span class="text-sm text-[#415a77]">مرا به خاطر بسپار</span>
                        </label>

                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-xs text-[#415a77] hover:text-[#1b263b] transition-colors underline underline-offset-2">
                                فراموشی رمز عبور؟
                            </a>
                        @endif
                    </div>

                    {{-- Submit — dark bg → light text ✓ --}}
                    <button type="submit"
                            class="w-full py-3 px-4
                                   bg-[#1b263b] text-[#e0e1dd] font-bold text-sm
                                   rounded-lg hover:bg-[#0d1b2a]
                                   active:scale-[0.98] transition-all duration-150">
                        ورود
                    </button>

                </form>
            </div>

            {{-- Footer link --}}
            <div class="border-t border-[#778da9]/15 px-8 py-5 text-center bg-[#e0e1dd]/30">
                <p class="text-sm text-[#778da9]">
                    حساب کاربری ندارید؟
                    <a href="{{ route('register') }}"
                       class="text-[#1b263b] font-semibold hover:text-[#415a77] transition-colors mr-1">
                        ثبت‌نام کنید
                    </a>
                </p>
            </div>

        </div>

    </div>
</div>
@endsection