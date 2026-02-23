@extends('layouts.app')

@section('content')
<div dir="rtl" class="font-[vazirmatn,Vazirmatn,sans-serif]">

    {{-- ===== BREADCRUMB ===== --}}
    <section class="relative py-16 bg-[#1b263b] overflow-hidden">
        <img src="{{ asset('img/breadcrumbs-bg.jpg') }}"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-[#1b263b]/80"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2">درباره ما</h1>
            <nav class="flex items-center justify-center gap-2 text-sm text-[#778da9]">
                <a href="{{ url('/') }}" class="hover:text-[#e0e1dd] transition-colors">خانه</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">درباره ما</span>
            </nav>
        </div>
    </section>

    {{-- ===== ABOUT STORY ===== --}}
    <section class="py-16 sm:py-20 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="lg:col-span-7">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-2">شعار شرکت</h2>
                    <p class="text-[#778da9] text-sm mb-6">تاسیس ۱۳۹۵</p>
                    <h3 class="text-xl font-semibold text-[#415a77] mb-4">داستان ما</h3>
                    <p class="text-[#415a77] leading-relaxed mb-6">
                        شرکت پیشرو راه صنعت ساحل با تکیه بر توانمندی مهندسین مجرب و با دانش خود، پس از سالها فعالیت عمرانی (به ویژه در منطقه پارس جنوبی) و با توجه به نیازمندی‌های داخلی در جهت ساخت مصالح با مقاومت بالا به ویژه در زمینه بتن، رنگ و چسب کاشی، اقدام به تولید مواد افزودنی صنایع ساختمان نموده است. همچنین این شرکت با اخذ گواهینامه‌های صلاحیت پیمانکاری، ایمنی و ایزو اجرای موفق بیش از ۶۰ پروژه مختلف پیمانکاری در زمینه‌های مختلف ابنیه، راه، صنعت، تعمیرات تخصصی و … را در کارنامه دارد.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-[#415a77]">
                            <svg class="w-5 h-5 text-[#1b263b] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>رتبه ۳ رشته ابنیه</span>
                        </li>
                        <li class="flex items-center gap-3 text-[#415a77]">
                            <svg class="w-5 h-5 text-[#1b263b] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>رتبه ۵ راه و ترابری</span>
                        </li>
                        <li class="flex items-center gap-3 text-[#415a77]">
                            <svg class="w-5 h-5 text-[#1b263b] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>رتبه ۵ نفت و گاز</span>
                        </li>
                    </ul>
                    <a href="https://www.aparat.com/v/VueSt"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 text-[#1b263b] hover:text-[#415a77] font-medium transition-colors">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        تماشای ویدئو
                    </a>
                </div>
                <div class="lg:col-span-5">
                    <div class="rounded-xl overflow-hidden shadow-xl aspect-[4/3] bg-cover bg-center max-h-[400px] lg:max-h-none"
                         style="background-image: url('{{ asset('img/about.jpg') }}');"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STATS COUNTER ===== --}}
    <section class="py-16 sm:py-20 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <div class="flex items-center gap-4 p-6 bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/10">
                    <lord-icon src="https://cdn.lordicon.com/ggqtvqxi.json" trigger="loop" delay="500"
                               colors="primary:#1b263b,secondary:#778da9" class="shrink-0" style="width:64px;height:64px"></lord-icon>
                    <div>
                        <span class="block text-2xl font-bold text-[#1b263b]">۴۰</span>
                        <p class="text-sm text-[#415a77]">پروژه</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-6 bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/10">
                    <lord-icon src="https://cdn.lordicon.com/wbtzvepm.json" trigger="loop" delay="500"
                               colors="primary:#1b263b,secondary:#778da9" class="shrink-0" style="width:64px;height:64px"></lord-icon>
                    <div>
                        <span class="block text-2xl font-bold text-[#1b263b]">۳۰</span>
                        <p class="text-sm text-[#415a77]">محصولات</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-6 bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/10">
                    <lord-icon src="https://cdn.lordicon.com/dfxesbyu.json" trigger="loop" delay="500"
                               colors="primary:#1b263b,secondary:#778da9" class="shrink-0" style="width:64px;height:64px"></lord-icon>
                    <div>
                        <span class="block text-2xl font-bold text-[#1b263b]">۳</span>
                        <p class="text-sm text-[#415a77]">شهر</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-6 bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/10">
                    <lord-icon src="https://cdn.lordicon.com/ljvjsnvh.json" trigger="loop" delay="500"
                               colors="primary:#1b263b,secondary:#778da9" class="shrink-0" style="width:64px;height:64px"></lord-icon>
                    <div>
                        <span class="block text-2xl font-bold text-[#1b263b]">۱۲۰</span>
                        <p class="text-sm text-[#415a77]">کارمند</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CERTIFICATES ===== --}}
    <section x-data="{
        active: 'iso9001',
        imgs: {
            iso9001: '{{ asset('img/standards/ISO9001.jpg') }}',
            safety: '{{ asset('img/standards/safty-1.jpg') }}',
            iso14001: '{{ asset('img/standards/ISO14001.jpg') }}',
            iso45001: '{{ asset('img/standards/ISO45001.jpg') }}'
        }
    }" class="py-16 sm:py-20 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 order-2 lg:order-1">
                    <div class="rounded-xl overflow-hidden shadow-xl bg-white aspect-[4/3] flex items-center justify-center p-8">
                        <img :src="imgs[active]"
                             :alt="'گواهینامه ' + active"
                             class="max-h-full max-w-full object-contain">
                    </div>
                </div>
                <div class="lg:col-span-6 order-1 lg:order-2">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-8">گواهینامه‌ها</h2>
                    <div class="space-y-4">
                        <button @click="active = 'iso9001'"
                                :class="active === 'iso9001' ? 'bg-[#1b263b]/10 border-[#415a77]' : 'border-transparent hover:bg-[#1b263b]/5'"
                                class="w-full text-right flex items-start gap-4 p-4 rounded-xl border-2 transition-all duration-200 group">
                            <div class="w-10 h-10 rounded-lg bg-[#415a77]/20 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-[#1b263b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-[#1b263b] group-hover:text-[#415a77]">دارای گواهینامه ISO 9001</h3>
                                <p class="text-sm text-[#778da9] mt-0.5">سیستم‌های مدیریت کیفیت</p>
                            </div>
                        </button>
                        <button @click="active = 'safety'"
                                :class="active === 'safety' ? 'bg-[#1b263b]/10 border-[#415a77]' : 'border-transparent hover:bg-[#1b263b]/5'"
                                class="w-full text-right flex items-start gap-4 p-4 rounded-xl border-2 transition-all duration-200 group">
                            <div class="w-10 h-10 rounded-lg bg-[#415a77]/20 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-[#1b263b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-[#1b263b] group-hover:text-[#415a77]">گواهی‌نامه صلاحیت ایمنی پیمانکار</h3>
                            </div>
                        </button>
                        <button @click="active = 'iso14001'"
                                :class="active === 'iso14001' ? 'bg-[#1b263b]/10 border-[#415a77]' : 'border-transparent hover:bg-[#1b263b]/5'"
                                class="w-full text-right flex items-start gap-4 p-4 rounded-xl border-2 transition-all duration-200 group">
                            <div class="w-10 h-10 rounded-lg bg-[#415a77]/20 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-[#1b263b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-[#1b263b] group-hover:text-[#415a77]">دارای گواهینامه ISO 14001</h3>
                                <p class="text-sm text-[#778da9] mt-0.5">سیستم‌های مدیریت محیط زیست</p>
                            </div>
                        </button>
                        <button @click="active = 'iso45001'"
                                :class="active === 'iso45001' ? 'bg-[#1b263b]/10 border-[#415a77]' : 'border-transparent hover:bg-[#1b263b]/5'"
                                class="w-full text-right flex items-start gap-4 p-4 rounded-xl border-2 transition-all duration-200 group">
                            <div class="w-10 h-10 rounded-lg bg-[#415a77]/20 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-[#1b263b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-[#1b263b] group-hover:text-[#415a77]">دارای گواهینامه ISO 45001</h3>
                                <p class="text-sm text-[#778da9] mt-0.5">سیستم‌های مدیریت ایمنی و بهداشت محیط</p>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STANDARDS GRID ===== --}}
    <section class="py-16 sm:py-20 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b]">استانداردها</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                $standards = [
                    ['img' => 'super lubricant renew.jpg', 'title' => 'مواد افزودنی بتن با ویژگی فوق کاهنده آب / فوق روان کننده'],
                    ['img' => 'Gray stainless steel.jpg', 'title' => 'رنگ پوشش زیرین بر پایه رزین آلکید'],
                    ['img' => 'matte oily.jpg', 'title' => 'رنگ روغنی مات آلکیدی حلال پایه جهت مصارف داخل ساختمان'],
                    ['img' => 'Ocher stainless steel.jpg', 'title' => 'رنگ آستری بر پایه رزین آلکید و اکسید آهن'],
                    ['img' => 'plastic and half plastic.jpg', 'title' => 'پوشرنگ امولسینی بر پایه رزین پلی وینیل استات (پلاستیک و نیمه پلاستیک) با ویژگی پلاستیک'],
                    ['img' => 'polished oil.jpg', 'title' => 'جلای الکیدی براق برای مصارف داخلی'],
                    ['img' => 'shiny oily.jpg', 'title' => 'پوشرنگ روغنی براق آلکیدی حلال پایه'],
                ];
                @endphp

                @foreach($standards as $item)
                <div class="group bg-[#e0e1dd] rounded-xl overflow-hidden shadow-md hover:shadow-xl border border-[#778da9]/10 hover:border-[#415a77]/20 transition-all duration-300">
                    <div class="aspect-square bg-white p-6 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('img/standards/' . $item['img']) }}"
                             alt="{{ $item['title'] }}"
                             class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-5 text-center">
                        <h3 class="font-medium text-[#1b263b] text-sm leading-relaxed">{{ $item['title'] }}</h3>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection
