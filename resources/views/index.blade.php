@extends('layouts.app')

@use('App\Support\PublicSite')

@section('content')
<div>

    {{-- =============================================
         HERO SECTION — Alpine.js carousel
         ============================================= --}}
    <section
        x-data="{
            current: 0,
            slides: [
                { src: '/img/hero-carousel/hero-carousel-1.webp', pos: 'center' },
                { src: '/img/hero-carousel/hero-carousel-2.webp', pos: 'top' },
                { src: '/img/hero-carousel/hero-carousel-3.webp', pos: 'center' },
                { src: '/img/hero-carousel/hero-carousel-4.webp', pos: 'top' },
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
        class="relative h-[60vh] min-h-[420px] overflow-hidden">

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
                {{ __('site.home.heading') }}
                </h1>
                <p class="text-[#778da9] text-sm md:text-base leading-7 mb-6 max-w-2xl mx-auto">
                    {{ __('site.home.intro') }}
                </p>
                <a href="{{ PublicSite::route('site.about') }}"
                  class="inline-flex items-center gap-2 px-8 py-3.5
                          bg-[#e0e1dd] text-[#1b263b] font-bold text-sm
                          rounded-lg shadow-lg hover:bg-white
                          active:scale-95 transition-all duration-150">
                    {{ __('site.common.learn_more') }}
                    <svg class="w-4 h-4 ltr:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            </div>
        </div>

        <button @click="prev()"
                class="absolute start-4 top-1/2 -translate-y-1/2 z-20
                      w-11 h-11 rounded-full bg-[#1b263b]/70 hover:bg-[#1b263b]
                      text-[#e0e1dd] flex items-center justify-center
                      transition-all duration-150 backdrop-blur-sm"
                aria-label="{{ __('site.common.previous') }}">
            <svg class="w-5 h-5 ltr:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        <button @click="next()"
                class="absolute end-4 top-1/2 -translate-y-1/2 z-20
                      w-11 h-11 rounded-full bg-[#1b263b]/70 hover:bg-[#1b263b]
                      text-[#e0e1dd] flex items-center justify-center
                      transition-all duration-150 backdrop-blur-sm"
                aria-label="{{ __('site.common.next') }}">
            <svg class="w-5 h-5 ltr:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-4">{{ __('site.nav.about') }}</h2>
                    <p class="text-[#415a77] leading-relaxed mb-4">
                        {{ __('site.home.about_first') }}
                    </p>
                    <p class="text-[#415a77] leading-relaxed">
                        {{ __('site.home.about_second') }}
                    </p>
                </div>
                <div class="shrink-0">
                    <img src="{{ asset('img/BYL.webp') }}"
                         alt="{{ __('site.company') }}"
                         class="rounded-xl shadow-xl w-full max-w-md max-h-[300px] object-cover object-top">
                </div>
            </div>
        </div>
    </section>


    {{-- =============================================
     STATS (Optimized Mobile-First)
     ============================================= --}}
    <section class="py-12 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                @foreach([
                    [
                        'icon'  => 'https://cdn.lordicon.com/ggqtvqxi.json',
                        'num'   => __('site.company_info.project_count'),
                        'label' => __('site.company_info.projects'),
                        'sub'   => __('site.company_info.project_types'),
                        'ranks' => [],
                    ],
                    [
                        'icon'  => 'https://cdn.lordicon.com/yxyampao.json',
                        'num'   => null,
                        'label' => __('site.company_info.qualifications'),
                        'sub'   => null,
                        'ranks' => [__('site.company_info.building_grade'), __('site.company_info.roads_grade'), __('site.company_info.oil_grade')],
                    ],
                    [
                        'icon'  => 'https://cdn.lordicon.com/abfverha.json',
                        'num'   => __('site.company_info.years_count'),
                        'label' => __('site.company_info.years'),
                        'sub'   => __('site.company_info.south_pars'),
                        'ranks' => [],
                    ],
                    [
                        'icon'  => 'https://cdn.lordicon.com/ljvjsnvh.json',
                        'num'   => __('site.company_info.staff_count'),
                        'label' => __('site.company_info.staff'),
                        'sub'   => __('site.company_info.specialists'),
                        'ranks' => [],
                    ],
                ] as $stat)

                <div class="flex flex-col sm:flex-row sm:items-center gap-4
                            px-5 py-5 bg-[#e0e1dd] rounded-2xl
                            border border-[#778da9]/10
                            hover:border-[#415a77]/20
                            shadow-sm hover:shadow-md
                            transition-all duration-300">

                    {{-- Icon --}}
                    <div class="flex justify-center sm:justify-start">
                        <lord-icon src="{{ $stat['icon'] }}"
                                trigger="loop"
                                delay="1000"
                                colors="primary:#1b263b,secondary:#415a77"
                                style="width:44px;height:44px;"
                                class="sm:w-[52px] sm:h-[52px]">
                        </lord-icon>
                    </div>

                    {{-- Content --}}
                    <div class="text-center sm:text-start min-w-0">

                        @if(!empty($stat['ranks']))

                            <p class="text-sm font-bold text-[#415a77] mb-2">
                                {{ $stat['label'] }}
                            </p>

                            <div class="space-y-1">
                                @foreach($stat['ranks'] as $rank)
                                    <p class="text-xs sm:text-sm text-[#1b263b] font-medium">
                                        {{ $rank }}
                                    </p>
                                @endforeach
                            </div>

                        @else

                            <span class="block text-2xl sm:text-xl lg:text-2xl font-extrabold text-[#1b263b] leading-tight">
                                {{ $stat['num'] }}
                            </span>

                            <p class="text-sm font-semibold text-[#415a77] mt-1">
                                {{ $stat['label'] }}
                            </p>

                            @if($stat['sub'])
                                <p class="text-xs text-[#778da9] mt-1 hidden sm:block">
                                    {{ $stat['sub'] }}
                                </p>
                            @endif

                        @endif

                    </div>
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
                        {{ __('site.concrete.heading') }}
                    </h2>
                    <p class="text-[#415a77] leading-relaxed mb-3">
                        {{ __('site.home.concrete_intro') }}
                    </p>
                    <p class="text-[#415a77] leading-relaxed mb-4">
                        {{ __('site.home.concrete_details') }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ PublicSite::route('concrete') }}"
                           class="inline-flex items-center px-6 py-3 rounded-lg bg-[#1b263b] text-[#e0e1dd] text-sm font-semibold shadow-sm hover:bg-[#0d1b2a] active:scale-95 transition-all duration-150">
                            {{ __('site.home.concrete_link') }}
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
                         style="background-image: url('{{ asset('img/concrete/main.webp') }}');">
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
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-1">{{ __('site.nav.projects') }}</h2>
                <p class="text-sm text-[#415a77]">{{ __('site.home.active_projects') }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($projects as $project)
                <a href="{{ PublicSite::route('site.project', ['project' => $project]) }}"
                   class="group block bg-[#e0e1dd] rounded-xl overflow-hidden shadow-md hover:shadow-xl
                          transition-all duration-300 border border-[#778da9]/10 hover:border-[#415a77]/20">
                    <div class="flex flex-col sm:flex-row">
                        <div class="sm:w-2/5 min-h-[180px] sm:min-h-[200px] bg-cover bg-center shrink-0"
                             style="background-image: url('{{ asset($project->mainimg) }}');"></div>
                        <div class="flex-1 p-5 flex flex-col justify-center">
                            <h3 class="text-lg font-bold text-[#1b263b] group-hover:text-[#415a77] transition-colors mb-2" dir="auto">
                                {{ $projectTranslations[$project->id]['title'] ?? $project->title }}
                            </h3>
                            <div class="text-sm text-[#415a77] line-clamp-3 project-description" dir="auto">
                                {{ $projectTranslations[$project->id]['summary'] ?? html_entity_decode(strip_tags($project->description), ENT_QUOTES | ENT_HTML5, 'UTF-8') }}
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
         <section class="bg-[#e0e1dd] py-10 border-y border-[#778da9]/15 overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 mb-8">
                <p class="text-center text-xs font-semibold tracking-[0.2em] uppercase text-[#778da9]">
                    {{ __('site.company_info.clients') }}
                </p>
            </div>

            <div class="relative">
                {{-- Fade edges --}}
                <div class="absolute right-0 top-0 bottom-0 w-20 z-10
                            bg-gradient-to-l from-[#e0e1dd] to-transparent pointer-events-none"></div>
                <div class="absolute left-0 top-0 bottom-0 w-20 z-10
                            bg-gradient-to-r from-[#e0e1dd] to-transparent pointer-events-none"></div>

                <div class="swiper clients-swiper">
                    <div class="swiper-wrapper items-center">
                        @foreach([
                            '/img/clients/client-1.png',
                            '/img/clients/client-2.png',
                            '/img/clients/client-3.png',
                            '/img/clients/client-4.png',
                            '/img/clients/client-5.png',
                            '/img/clients/client-6.png',
                            '/img/clients/client-7.png',
                            '/img/clients/client-8.png',
                        ] as $logo)
                        <div class="swiper-slide !flex items-center justify-center px-4">
                            <img src="{{ $logo }}"
                                alt="{{ __('site.company_info.client_logo') }}"
                                class="max-h-20 w-auto object-contain opacity-90 hover:opacity-100
                                        transition-opacity duration-300">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css">
        <style>
            .clients-swiper .swiper-wrapper {
                transition-timing-function: linear !important;
            }
        </style>
        @endpush

        @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
        <script>
            new Swiper('.clients-swiper', {
                slidesPerView: 2,
                spaceBetween: 8,
                loop: true,
                speed: 4000,
                autoplay: {
                    delay: 0,
                    disableOnInteraction: false,
                },
                allowTouchMove: false,
                cssMode: false,
                freeMode: {
                    enabled: true,
                    momentum: false,
                },
                breakpoints: {
                    480:  { slidesPerView: 3 },
                    768:  { slidesPerView: 4 },
                    1024: { slidesPerView: 5 },
                    1280: { slidesPerView: 6 },
                },
            });
        </script>
        @endpush


    {{-- =============================================
         BLOGS SECTION
         ============================================= --}}
    @if(isset($blogs) && $blogs->count())
    <section class="py-12 sm:py-14 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-1">{{ __('site.nav.blogs') }}</h2>
                    <p class="text-sm text-[#415a77]">{{ __('site.home.recent_articles') }}</p>
                </div>
                <a href="{{ PublicSite::route('site.blogs') }}"
                   class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-[#415a77] hover:text-[#1b263b] transition-colors">
                    {{ __('site.home.all_articles') }}
                    <svg class="w-4 h-4 ltr:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($blogs as $blog)
                <a href="{{ PublicSite::route('site.blog', ['blog' => $blog]) }}"
                   class="group flex flex-col bg-white rounded-2xl overflow-hidden
                          border border-[#778da9]/15 shadow-sm
                          hover:shadow-md hover:border-[#415a77]/30
                          transition-all duration-300">
                    <div class="overflow-hidden relative aspect-[16/10] bg-[#1b263b]">
                        <img src="{{ asset($blog->mainimg) }}" alt="{{ $blogTranslations[$blog->id]['title'] ?? $blog->title }}"
                             class="w-full h-full object-cover opacity-90
                                    group-hover:scale-105 group-hover:opacity-100 transition-all duration-500">
                        <span class="absolute bottom-3 start-3 px-2.5 py-1 rounded-lg text-xs font-medium
                                     bg-[#1b263b]/80 text-[#e0e1dd] backdrop-blur-sm">
                            {{ PublicSite::articleDate($blog->created_at) }}
                        </span>
                    </div>
                    <div class="flex flex-col flex-1 p-5 gap-3">
                        <h3 class="font-bold text-[#1b263b] text-base leading-snug
                                   group-hover:text-[#415a77] transition-colors line-clamp-2" dir="auto">
                            {{ $blogTranslations[$blog->id]['title'] ?? $blog->title }}
                        </h3>
                        @if($blog->minidescription)
                        <p class="text-[#778da9] text-xs leading-6 line-clamp-3 flex-1" dir="auto">
                            {{ $blogTranslations[$blog->id]['minidescription'] ?? $blog->minidescription }}
                        </p>
                        @endif
                        <div class="flex items-center gap-1.5 text-xs font-semibold
                                    text-[#415a77] group-hover:text-[#1b263b]
                                    transition-colors pt-2 border-t border-[#778da9]/15 mt-auto">
                            {{ __('site.common.read_more') }}
                            <svg class="w-3.5 h-3.5 rtl:group-hover:-translate-x-1 ltr:group-hover:translate-x-1 ltr:rotate-180 transition-transform duration-200"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="mt-8 flex justify-center sm:hidden">
                <a href="{{ PublicSite::route('site.blogs') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-xs font-semibold
                          border border-[#1b263b]/40 text-[#1b263b] hover:bg-[#1b263b]/5 transition-colors">
                    {{ __('site.home.all_articles') }}
                </a>
            </div>
        </div>
    </section>
    @endif

</div>
@endsection
