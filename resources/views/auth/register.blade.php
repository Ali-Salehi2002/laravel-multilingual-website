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
                <h1 class="text-lg font-bold text-[#e0e1dd]">ایجاد حساب کاربری</h1>
                <p class="text-[#778da9] text-xs mt-1">برای استفاده از خدمات ثبت‌نام کنید</p>
            </div>

            {{-- Form --}}
            <div class="px-8 py-8">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    {{-- Name --}}
                    <div class="space-y-1.5">
                        <label for="name" class="block text-sm font-medium text-[#1b263b]">نام</label>
                        <input id="name"
                               type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="name"
                               class="w-full px-4 py-2.5 rounded-lg text-sm text-right
                                      bg-[#e0e1dd]/50 border border-[#778da9]/30
                                      text-[#1b263b] placeholder-[#778da9]
                                      focus:outline-none focus:border-[#415a77] focus:ring-2 focus:ring-[#415a77]/20
                                      transition-colors"
                               placeholder="نام خود را وارد کنید">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-medium text-[#1b263b]">ایمیل</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="username"
                               class="w-full px-4 py-2.5 rounded-lg text-sm text-right
                                      bg-[#e0e1dd]/50 border border-[#778da9]/30
                                      text-[#1b263b] placeholder-[#778da9]
                                      focus:outline-none focus:border-[#415a77] focus:ring-2 focus:ring-[#415a77]/20
                                      transition-colors"
                               placeholder="ایمیل خود را وارد کنید">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-medium text-[#1b263b]">رمز عبور</label>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="new-password"
                               class="w-full px-4 py-2.5 rounded-lg text-sm text-right
                                      bg-[#e0e1dd]/50 border border-[#778da9]/30
                                      text-[#1b263b] placeholder-[#778da9]
                                      focus:outline-none focus:border-[#415a77] focus:ring-2 focus:ring-[#415a77]/20
                                      transition-colors"
                               placeholder="رمز عبور انتخاب کنید">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-sm font-medium text-[#1b263b]">
                            تایید رمز عبور
                        </label>
                        <input id="password_confirmation"
                               type="password"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               class="w-full px-4 py-2.5 rounded-lg text-sm text-right
                                      bg-[#e0e1dd]/50 border border-[#778da9]/30
                                      text-[#1b263b] placeholder-[#778da9]
                                      focus:outline-none focus:border-[#415a77] focus:ring-2 focus:ring-[#415a77]/20
                                      transition-colors"
                               placeholder="رمز عبور را مجدداً وارد کنید">
                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit — dark bg → light text ✓ --}}
                    <button type="submit"
                            class="w-full py-3 px-4
                                   bg-[#1b263b] text-[#e0e1dd] font-bold text-sm
                                   rounded-lg hover:bg-[#0d1b2a]
                                   active:scale-[0.98] transition-all duration-150">
                        ثبت‌نام
                    </button>

                </form>
            </div>

            {{-- Footer link --}}
            <div class="border-t border-[#778da9]/15 px-8 py-5 text-center bg-[#e0e1dd]/30">
                <p class="text-sm text-[#778da9]">
                    قبلاً ثبت‌نام کرده‌اید؟
                    <a href="{{ route('login') }}"
                       class="text-[#1b263b] font-semibold hover:text-[#415a77] transition-colors mr-1">
                        وارد شوید
                    </a>
                </p>
            </div>

        </div>

    </div>
</div>
@endsection