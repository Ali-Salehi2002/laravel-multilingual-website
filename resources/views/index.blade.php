@extends('layouts.app')

@section('content')
<div dir="rtl">

    {{-- =============================================
         HERO SECTION — Alpine.js carousel
         ============================================= --}}
    <section
        x-data="{
            current: 0,
            slides: [
                { src: '/img/hero-carousel/hero-carousel-1.jpg', pos: 'center' },
                { src: '/img/hero-carousel/hero-carousel-2.jpg', pos: 'top' },
                { src: '/img/hero-carousel/hero-carousel-3.jpg', pos: 'center' },
                { src: '/img/hero-carousel/hero-carousel-4.jpg', pos: 'top' },
            ],
            autoplay: null,
            start() {
                this.autoplay = setInterval(() => {
                    this.current = (this.current + 1) % this.slides.length
                }, 5000)
            },
            prev() {
                clearInterval(this.autoplay)
                this.current = (this.current - 1 + this.slides.length) % this.slides.length
                this.start()
            },
            next() {
                clearInterval(this.autoplay)
                this.current = (this.current + 1) % this.slides.length
                this.start()
            }
        }"
        x-init="start()"
        class="relative h-[60vh] min-h-[420px] overflow-hidden"
        dir="rtl">

        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="current === index"
                x-transition:enter="transition ease-in-out duration-700"
                x-transition:enter-start="opacity-0 scale-105"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in-out duration-700"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="absolute inset-0 bg-cover"
                :style="`background-image: url('${slide.src}'); background-position: ${slide.pos}`">
            </div>
        </template>

        <div class="absolute inset-0 bg-gradient-to-t from-[#0d1b2a]/90 via-[#1b263b]/50 to-[#0d1b2a]/30"></div>

        <div class="relative z-10 h-full flex items-center justify-center text-center px-4">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-3xl md:text-5xl font-extrabold text-[#e0e1dd] leading-tight mb-6 drop-shadow-lg">
                    تولید کننده محصولات بتن صنعت ساختمان
                </h1>
                <p class="text-[#778da9] text-sm md:text-base leading-7 mb-6 max-w-2xl mx-auto">
                    شرکت پیشرو راه صنعت ساحل با تکیه بر توانمندی مهندسین مجرب، پس از سالها فعالیت عمرانی به ویژه در منطقه پارس جنوبی، اقدام به تولید مواد افزودنی بتن و محصولات ساختمانی نموده است.
                </p>
                <a href="{{ url('/about') }}"
                  class="inline-flex items-center gap-2 px-8 py-3.5
                          bg-[#e0e1dd] text-[#1b263b] font-bold text-sm
                          rounded-lg shadow-lg hover:bg-white
                          active:scale-95 transition-all duration-150">
                    بیشتر بدانید
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            </div>
        </div>

        <button @click="prev()"
                class="absolute right-4 top-1/2 -translate-y-1/2 z-20
                      w-11 h-11 rounded-full bg-[#1b263b]/70 hover:bg-[#1b263b]
                      text-[#e0e1dd] flex items-center justify-center
                      transition-all duration-150 backdrop-blur-sm"
                aria-label="قبلی">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        <button @click="next()"
                class="absolute left-4 top-1/2 -translate-y-1/2 z-20
                      w-11 h-11 rounded-full bg-[#1b263b]/70 hover:bg-[#1b263b]
                      text-[#e0e1dd] flex items-center justify-center
                      transition-all duration-150 backdrop-blur-sm"
                aria-label="بعدی">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5l-7 7 7 7"/>
            </svg>
        </button>

        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="current = index; clearInterval(autoplay); start()"
                        :class="current === index ? 'w-6 bg-[#e0e1dd]' : 'w-2 bg-[#778da9]/60'"
                        class="h-2 rounded-full transition-all duration-300">
                </button>
            </template>
        </div>

    </section>


    {{-- =============================================
         ABOUT SECTION
         ============================================= --}}
    <section class="py-12 sm:py-14 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-12">
                <div class="flex-1">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-4">درباره ما</h2>
                    <p class="text-[#415a77] leading-relaxed mb-4">
                        شرکت پیشرو راه صنعت ساحل با تکیه بر توانمندی مهندسین مجرب و با دانش خود، پس از سالها فعالیت عمرانی (به ویژه در منطقه پارس جنوبی)، در سال ۱۳۹۵، اقدام به تأسیس کارخانه و تولید مواد افزودنی بتن، چسب کاشی و رنگ ساختمانی با نام تجاری «PRSS» پیشرو کرده است.
                    </p>
                    <p class="text-[#415a77] leading-relaxed">
                        این شرکت با توجه به نیازمندی‌های داخلی در جهت ساخت مصالح با مقاومت بالا به ویژه در زمینه بتن، رنگ و چسب کاشی و با توجه به اختیار داشتن دانش و تجربه مهندسین متخصص در بخش صنعت و ساختمان اقدام به تولید مواد افزودنی صنایع ساختمان نموده است.
                    </p>
                </div>
                <div class="shrink-0">
                    <img src="{{ asset('img/BYL.jpg') }}"
                         alt="شرکت پیشرو راه صنعت ساحل"
                         class="rounded-xl shadow-xl w-full max-w-md max-h-[300px] object-cover object-top">
                </div>
            </div>
        </div>
    </section>


    {{-- =============================================
         WHY US — 4 trust signals, dark band
         ============================================= --}}
    <section class="bg-[#1b263b] py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-[#415a77]/20 rounded-2xl overflow-hidden">
                @foreach([
                    [
                        'num'   => '+۶۰',
                        'label' => 'پروژه موفق',
                        'sub'   => 'ابنیه، راه، صنعت و تعمیرات تخصصی',
                        'icon'  => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
                    ],
                    [
                        'num'   => '۴',
                        'label' => 'گواهینامه معتبر',
                        'sub'   => 'ISO 9001 · ISO 14001 · ISO 45001 · ایمنی',
                        'icon'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                    ],
                    [
                        'num'   => 'رتبه ۳',
                        'label' => 'ابنیه',
                        'sub'   => 'رتبه ۵ راه و ترابری · رتبه ۵ نفت و گاز',
                        'icon'  => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                    ],
                    [
                        'num'   => '+۱۰',
                        'label' => 'سال تجربه',
                        'sub'   => 'از جمله پارس جنوبی — حساس‌ترین منطقه صنعتی',
                        'icon'  => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
                    ],
                ] as $item)
                <div class="bg-[#1b263b] p-6 sm:p-8 flex flex-col gap-3">
                    <svg class="w-6 h-6 text-[#415a77]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"/>
                    </svg>
                    <div>
                        <span class="text-2xl sm:text-3xl font-extrabold text-[#e0e1dd]">{{ $item['num'] }}</span>
                        <p class="text-sm font-semibold text-[#778da9] mt-0.5">{{ $item['label'] }}</p>
                    </div>
                    <p class="text-xs text-[#415a77] leading-5">{{ $item['sub'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- =============================================
         CONCRETE SECTION
         ============================================= --}}
    <section class="py-12 sm:py-14 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-7">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-3">
                        بتن آماده و خدمات بتن
                    </h2>
                    <p class="text-[#415a77] leading-relaxed mb-3">
                        تمرکز اصلی ما بر تامین و فروش بتن آماده با کیفیت بالا برای انواع پروژه‌های عمرانی و ساختمانی است. از فونداسیون و اسکلت بتنی تا روسازی‌ها، متناسب با شرایط پروژه شما طرح اختلاط بهینه ارائه می‌شود.
                    </p>
                    <p class="text-[#415a77] leading-relaxed mb-4">
                        برای آشنایی با انواع بتن، شیوه تامین و خدمات مرتبط می‌توانید صفحه اختصاصی بتن را ببینید یا مستقیماً با ما تماس بگیرید.
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('concrete') }}"
                           class="inline-flex items-center px-6 py-3 rounded-lg bg-[#1b263b] text-[#e0e1dd] text-sm font-semibold shadow-sm hover:bg-[#0d1b2a] active:scale-95 transition-all duration-150">
                            خدمات بتن آماده
                        </a>
                        <a href="tel:07136470048"
                           class="inline-flex items-center px-6 py-3 rounded-lg border border-[#1b263b]/50 text-[#1b263b] text-sm font-semibold hover:bg-[#1b263b]/5 active:scale-95 transition-all duration-150"
                           dir="ltr">
                            07136470048 - 9
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <div class="rounded-xl overflow-hidden shadow-xl bg-cover bg-center aspect-[4/3] max-h-[260px] lg:max-h-none"
                         style="background-image: url('{{ asset('img/concrete/main.png') }}');">
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- =============================================
         PROJECTS SECTION
         ============================================= --}}
    <section class="py-12 sm:py-14 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-8">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-1">پروژه‌ها</h2>
                <p class="text-sm text-[#415a77]">پروژه‌های در حال اجرا</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($projects as $project)
                <a href="{{ url('/projects/' . $project->id) }}"
                   class="group block bg-[#e0e1dd] rounded-xl overflow-hidden shadow-md hover:shadow-xl
                          transition-all duration-300 border border-[#778da9]/10 hover:border-[#415a77]/20">
                    <div class="flex flex-col sm:flex-row">
                        <div class="sm:w-2/5 min-h-[180px] sm:min-h-[200px] bg-cover bg-center shrink-0"
                             style="background-image: url('{{ $project->mainimg }}');"></div>
                        <div class="flex-1 p-5 flex flex-col justify-center">
                            <h3 class="text-lg font-bold text-[#1b263b] group-hover:text-[#415a77] transition-colors mb-2">
                                {{ $project->title }}
                            </h3>
                            <div class="text-sm text-[#415a77] line-clamp-3 project-description">
                                {!! strip_tags(str_replace('&nbsp;', ' ', $project->description)) !!}
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>


    {{-- =============================================
         CLIENT LOGOS
         ============================================= --}}
    <section class="bg-[#e0e1dd] py-12 border-y border-[#778da9]/15">
        <div class="max-w-7xl mx-auto px-6">
            <p class="text-center text-xs font-semibold tracking-[0.2em] uppercase text-[#778da9] mb-8">
                مورد اعتماد کارفرمایان بزرگ
            </p>
            {{-- Add your logo files to /public/img/clients/ and update paths below --}}
            <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-4 items-center">
                @foreach([
                    '/img/clients/client-1.png',
                    '/img/clients/client-2.png',
                    '/img/clients/client-3.png',
                    '/img/clients/client-4.png',
                    '/img/clients/client-5.png',
                    '/img/clients/client-6.png',
                ] as $logo)
                <div class="flex items-center justify-center p-3 rounded-xl
                            grayscale opacity-50 hover:grayscale-0 hover:opacity-100
                            transition-all duration-300">
                    <img src="{{ $logo }}" alt="client" class="max-h-10 w-auto object-contain">
                </div>
                @endforeach
            </div>
        </div>
    </section>


    {{-- =============================================
         BLOGS SECTION
         ============================================= --}}
    @if(isset($blogs) && $blogs->count())
    <section class="py-12 sm:py-14 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-1">مقالات</h2>
                    <p class="text-sm text-[#415a77]">آخرین مطالب و مقالات تخصصی</p>
                </div>
                <a href="{{ url('/blogs') }}"
                   class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-[#415a77] hover:text-[#1b263b] transition-colors">
                    مشاهده همه مقالات
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($blogs as $blog)
                <a href="/blogs/{{ $blog->id }}"
                   class="group flex flex-col bg-white rounded-2xl overflow-hidden
                          border border-[#778da9]/15 shadow-sm
                          hover:shadow-md hover:border-[#415a77]/30
                          transition-all duration-300">
                    <div class="overflow-hidden relative aspect-[16/10] bg-[#1b263b]">
                        <img src="{{ $blog->mainimg }}" alt="{{ $blog->title }}"
                             class="w-full h-full object-cover opacity-90
                                    group-hover:scale-105 group-hover:opacity-100 transition-all duration-500">
                        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg text-xs font-medium
                                     bg-[#1b263b]/80 text-[#e0e1dd] backdrop-blur-sm">
                            {{ jdate($blog->created_at)->format(' %d %B ') }}
                        </span>
                    </div>
                    <div class="flex flex-col flex-1 p-5 gap-3">
                        <h3 class="font-bold text-[#1b263b] text-base leading-snug
                                   group-hover:text-[#415a77] transition-colors line-clamp-2">
                            {{ $blog->title }}
                        </h3>
                        @if($blog->minidescription)
                        <p class="text-[#778da9] text-xs leading-6 line-clamp-3 flex-1">
                            {{ $blog->minidescription }}
                        </p>
                        @endif
                        <div class="flex items-center gap-1.5 text-xs font-semibold
                                    text-[#415a77] group-hover:text-[#1b263b]
                                    transition-colors pt-2 border-t border-[#778da9]/15 mt-auto">
                            بیشتر بخوانید
                            <svg class="w-3.5 h-3.5 group-hover:-translate-x-1 transition-transform duration-200"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="mt-8 flex justify-center sm:hidden">
                <a href="{{ url('/blogs') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-xs font-semibold
                          border border-[#1b263b]/40 text-[#1b263b] hover:bg-[#1b263b]/5 transition-colors">
                    مشاهده همه مقالات
                </a>
            </div>
        </div>
    </section>
    @endif

</div>
@endsection