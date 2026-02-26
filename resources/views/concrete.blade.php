@extends('layouts.app')

@section('content')
<div dir="rtl" class="font-[vazirmatn,Vazirmatn,sans-serif]">

    {{-- ===== BREADCRUMB ===== --}}
    <section class="relative py-16 bg-[#1b263b] overflow-hidden">
        <img src="{{ asset('img/breadcrumbs-bg.webp') }}"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-[#1b263b]/80"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2">بتن آماده و خدمات بتن</h1>
            <nav class="flex items-center justify-center gap-2 text-sm text-[#778da9]">
                <a href="{{ url('/') }}" class="hover:text-[#e0e1dd] transition-colors">خانه</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">بتن</span>
            </nav>
        </div>
    </section>

    {{-- ===== CONCRETE OVERVIEW ===== --}}
    <section class="py-16 sm:py-20 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
                <div class="lg:col-span-7">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-4">
                        تامین و فروش بتن آماده
                    </h2>
                    <p class="text-[#415a77] leading-relaxed mb-4">
                        شرکت پیشرو راه صنعت ساحل با تکیه بر تجربه اجرایی خود در پروژه‌های بزرگ عمرانی، امروز تمرکز خود را
                        بر تامین، تولید و فروش بتن آماده با کیفیت بالا قرار داده است. انواع طرح اختلاط متناسب با نیاز
                        پروژه شما طراحی و تامین می‌شود.
                    </p>
                    <p class="text-[#415a77] leading-relaxed mb-6">
                        از فونداسیون و سازه‌های بتنی تا روسازی‌ها و سازه‌های خاص، تیم ما آماده است متناسب با شرایط محیطی،
                        مقاومت مورد نیاز و محدودیت‌های اجرایی، بهترین پیشنهاد بتن را در اختیار شما قرار دهد.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                        <div class="p-4 rounded-xl bg-[#d0d1cc]/60 border border-[#778da9]/20">
                            <h3 class="font-semibold text-[#1b263b] mb-2 text-sm sm:text-base">
                                انواع رده‌های مقاومتی
                            </h3>
                            <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                                تولید بتن در رده‌های مختلف مقاومتی متناسب با نقشه‌های سازه‌ای و ضوابط آیین‌نامه‌ای.
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#d0d1cc]/60 border border-[#778da9]/20">
                            <h3 class="font-semibold text-[#1b263b] mb-2 text-sm sm:text-base">
                                طرح‌های ویژه و افزودنی‌ها
                            </h3>
                            <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                                استفاده از افزودنی‌های تخصصی برای روانی، دوام، آب‌بندی و بتن‌ریزی در شرایط خاص آب‌وهوایی.
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#d0d1cc]/60 border border-[#778da9]/20">
                            <h3 class="font-semibold text-[#1b263b] mb-2 text-sm sm:text-base">
                                کنترل کیفیت مداوم
                            </h3>
                            <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                                نمونه‌گیری، آزمایش و پایش مستمر کیفیت بتن از مرحله تولید تا اجرا در کارگاه.
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#d0d1cc]/60 border border-[#778da9]/20">
                            <h3 class="font-semibold text-[#1b263b] mb-2 text-sm sm:text-base">
                                پشتیبانی فنی پروژه
                            </h3>
                            <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                                همراهی مهندسین شرکت در انتخاب طرح اختلاط، زمان‌بندی تامین و مشاوره فنی در حین اجرا.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ url('client_orders/create') }}"
                           class="inline-flex items-center px-6 py-3 rounded-lg bg-[#1b263b] text-[#e0e1dd] text-sm font-semibold shadow-sm hover:bg-[#0d1b2a] active:scale-95 transition-all duration-150">
                            ثبت سفارش بتن
                        </a>
                        <a href="tel:07136470048"
                           class="inline-flex items-center px-6 py-3 rounded-lg border border-[#1b263b]/50 text-[#1b263b] text-sm font-semibold hover:bg-[#1b263b]/5 active:scale-95 transition-all duration-150"
                           dir="ltr">
                            07136470048 - 9
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-xl overflow-hidden shadow-xl bg-cover bg-center aspect-[4/3] max-h-[420px] lg:max-h-none"
                         style="background-image: url('{{ asset('img/concrete/main.webp') }}');">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CONCRETE USE CASES ===== --}}
    <section class="py-16 sm:py-20 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-3">
                    کاربردهای بتن در پروژه‌های شما
                </h2>
                <p class="text-[#415a77] text-sm sm:text-base max-w-2xl mx-auto">
                    متناسب با هر نوع سازه، شرایط آب‌وهوایی و محدودیت اجرایی، بتن مناسب توسط تیم ما انتخاب و تامین می‌شود.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/15 p-5 flex flex-col gap-3">
                    <h3 class="font-semibold text-[#1b263b] text-sm sm:text-base">
                        سازه‌های بتنی سنگین
                    </h3>
                    <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                        فونداسیون‌ها، ستون‌ها، دیوارهای برشی و دال‌ها با بتن‌های مقاوم، کم‌نفوذ و متناسب با ضوابط آیین‌نامه‌ای.
                    </p>
                </div>
                <div class="bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/15 p-5 flex flex-col gap-3">
                    <h3 class="font-semibold text-[#1b263b] text-sm sm:text-base">
                        روسازی‌ها و محوطه‌سازی
                    </h3>
                    <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                        بتن مناسب برای محوطه‌سازی صنعتی، پارکینگ‌ها و مسیرهای تردد با دوام و مقاومت سایشی بالا.
                    </p>
                </div>
                <div class="bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/15 p-5 flex flex-col gap-3">
                    <h3 class="font-semibold text-[#1b263b] text-sm sm:text-base">
                        شرایط محیطی خاص
                    </h3>
                    <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                        بتن مقاوم در برابر خوردگی، سیکل ذوب و یخ، محیط‌های خورنده و سازه‌های ساحلی با استفاده از طرح‌های ویژه.
                    </p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

