@extends('layouts.app')

@section('content')
<div dir="rtl" class="font-[vazirmatn,Vazirmatn,sans-serif]">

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
        class="relative h-[70vh] min-h-[500px] overflow-hidden"
        dir="rtl">

        {{-- Slides --}}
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

        {{-- Gradient overlay --}}
        <div class="absolute inset-0 bg-gradient-to-t from-[#0d1b2a]/90 via-[#1b263b]/50 to-[#0d1b2a]/30"></div>

        {{-- Hero Content --}}
        <div class="relative z-10 h-full flex items-center justify-center text-center px-4">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-3xl md:text-5xl font-extrabold text-[#e0e1dd] leading-tight mb-6 drop-shadow-lg">
                    تولید کننده محصولات بتن صنعت ساختمان
                </h1>
                <p class="text-[#778da9] text-sm md:text-base leading-8 mb-8 max-w-2xl mx-auto">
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

        {{-- Prev / Next controls --}}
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

        {{-- Dot indicators --}}
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="current = index; clearInterval(autoplay); start()"
                        :class="current === index ? 'w-6 bg-[#e0e1dd]' : 'w-2 bg-[#778da9]/60'"
                        class="h-2 rounded-full transition-all duration-300">
                </button>
            </template>
        </div>

    </section>
    {{-- End Hero --}}

    {{-- ===== ABOUT SECTION ===== --}}
    <section class="py-16 sm:py-20 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
                <div class="flex-1">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-6">درباره ما</h2>
                    <p class="text-[#415a77] leading-relaxed mb-4">
                        شرکت پیشرو راه صنعت ساحل با تکیه بر توانمندی مهندسین مجرب و با دانش خود، پس از سالها فعالیت عمرانی (به ویژه در منطقه پارس جنوبی)، در سال ۱۳۹۵، اقدام به تأسیس کارخانه و تولید مواد افزودنی بتن، چسب کاشی و رنگ ساختمانی با نام تجاری «PRSS» پیشرو کرده است.
                    </p>
                    <p class="text-[#415a77] leading-relaxed">
                        این شرکت با توجه به نیازمندی‌های داخلی در جهت ساخت مصالح با مقاومت بالا به ویژه در زمینه بتن، رنگ و چسب کاشی و با توجه به اختیار داشتن دانش و تجربه مهندسین متخصص در بخش صنعت و ساختمان اقدام به تولید مواد افزودنی صنایع ساختمان نموده است و امیدوار است با تلاش و کوشش مضاعف متخصصین خود گامی بلند و رو به جلو در راستای اهداف عمرانی کشور به ویژه در صنعت ساختمان بردارد.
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

    {{-- ===== PROJECTS SECTION ===== --}}
    <section class="py-16 sm:py-20 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-2">پروژه‌ها</h2>
                <p class="text-[#415a77]">پروژه‌های در حال اجرا</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($projects as $project)
                <a href="{{ url('/projects/' . $project->id) }}"
                   class="group block bg-[#e0e1dd] rounded-xl overflow-hidden shadow-md hover:shadow-xl
                          transition-all duration-300 border border-[#778da9]/10 hover:border-[#415a77]/20">
                    <div class="flex flex-col sm:flex-row">
                        <div class="sm:w-2/5 min-h-[180px] sm:min-h-[200px] bg-cover bg-center shrink-0"
                             style="background-image: url('{{ $project->mainimg }}');"></div>
                        <div class="flex-1 p-6 flex flex-col justify-center">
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

</div>
@endsection
