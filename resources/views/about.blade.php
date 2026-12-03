@extends('layouts.app')

@use('App\Support\PublicSite')

@section('content')
<div>

    {{-- =============================================
         BREADCRUMB
         ============================================= --}}
    <section class="relative py-16 bg-[#1b263b] overflow-hidden">
        <img src="{{ asset('img/breadcrumbs-bg.webp') }}"
             alt="" aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-[#1b263b]/80"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2">{{ __('site.nav.about') }}</h1>
            <nav class="flex items-center justify-center gap-2 text-sm text-[#778da9]">
                <a href="{{ PublicSite::route('site.home') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.home') }}</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">{{ __('site.nav.about') }}</span>
            </nav>
        </div>
    </section>


    {{-- =============================================
         COMPANY STORY
         ============================================= --}}
    <section class="py-16 sm:py-20 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="lg:col-span-7">
                    <span class="text-xs font-semibold tracking-[0.2em] uppercase text-[#778da9]">{{ __('site.about.founded') }}</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mt-2 mb-6">{{ __('site.about.story') }}</h2>
                    <p class="text-[#415a77] leading-relaxed mb-5">
                        {{ __('site.about.intro') }}
                    </p>

                    {{-- Rankings --}}
                    <ul class="space-y-3 mb-8">
                        @foreach([__('site.company_info.building_grade'), __('site.company_info.roads_grade'), __('site.company_info.oil_grade')] as $rank)
                        <li class="flex items-center gap-3 text-[#415a77]">
                            <svg class="w-5 h-5 text-[#1b263b] shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ $rank }}</span>
                        </li>
                        @endforeach
                    </ul>

                    <a href="https://www.aparat.com/v/VueSt"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 text-[#1b263b] hover:text-[#415a77] font-medium transition-colors">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        {{ __('site.about.watch_video') }}
                    </a>
                </div>
                <div class="lg:col-span-5">
                    <div class="rounded-xl overflow-hidden shadow-xl aspect-[4/3] bg-cover bg-center"
                         style="background-image: url('{{ asset('img/about.jpg') }}');"></div>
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
         CERTIFICATES — interactive tabs
         ============================================= --}}
    <section x-data="{
        active: 'iso9001',
        imgs: {
            iso9001:  '{{ asset('img/standards/ISO9001.jpg') }}',
            safety:   '{{ asset('img/standards/safty-1.jpg') }}',
            iso14001: '{{ asset('img/standards/ISO14001.jpg') }}',
            iso45001: '{{ asset('img/standards/ISO45001.jpg') }}'
        }
    }" class="py-10 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex items-center gap-3 mb-6">
                <span class="text-xs font-semibold tracking-[0.2em] uppercase text-[#778da9]">{{ __('site.about.accreditation') }}</span>
                <div class="flex-1 h-px bg-[#778da9]/20"></div>
                <h2 class="text-base font-bold text-[#1b263b]">{{ __('site.about.certificates') }}</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">

                {{-- Certificate image --}}
                <div class="lg:col-span-5 order-2 lg:order-1">
                    <div class="rounded-xl overflow-hidden shadow-md bg-white
                                flex items-center justify-center p-6 aspect-[4/3]">
                        <img :src="imgs[active]" :alt="__('site.about.certificate') + active"
                             class="max-h-full max-w-full object-contain">
                    </div>
                </div>

                {{-- Tab buttons --}}
                <div class="lg:col-span-7 order-1 lg:order-2 space-y-2">
                    @foreach([
                        ['key' => 'iso9001',  'title' => 'ISO 9001',  'sub' => __('site.about.quality')],
                        ['key' => 'safety',   'title' => __('site.about.contractor_safety'), 'sub' => ''],
                        ['key' => 'iso14001', 'title' => 'ISO 14001', 'sub' => __('site.about.environment')],
                        ['key' => 'iso45001', 'title' => 'ISO 45001', 'sub' => __('site.about.health_safety')],
                    ] as $cert)
                    <button @click="active = '{{ $cert['key'] }}'"
                            :class="active === '{{ $cert['key'] }}' ? 'bg-[#1b263b]/8 border-[#415a77]' : 'border-transparent hover:bg-[#1b263b]/5'"
                            class="w-full text-start flex items-center gap-3 px-4 py-3
                                   rounded-xl border-2 transition-all duration-200 group">
                        <div class="w-7 h-7 rounded-lg bg-[#415a77]/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-[#1b263b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="text-start">
                            <span class="font-bold text-[#1b263b] group-hover:text-[#415a77] text-sm transition-colors">
                                {{ $cert['title'] }}
                            </span>
                            @if($cert['sub'])
                            <span class="text-xs text-[#778da9] ms-2">— {{ $cert['sub'] }}</span>
                            @endif
                        </div>
                    </button>
                    @endforeach
                </div>

            </div>
        </div>
    </section>


    {{-- =============================================
         STANDARDS GRID — smaller cards + click to enlarge
         ============================================= --}}
    <section class="py-10 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center gap-3 mb-6">
                <span class="text-xs font-semibold tracking-[0.2em] uppercase text-[#778da9]">{{ __('site.about.certified_products') }}</span>
                <div class="flex-1 h-px bg-[#778da9]/20"></div>
                <h2 class="text-base font-bold text-[#1b263b]">{{ __('site.about.standards') }}</h2>
            </div>

            @php
            $standards = [
                ['img' => 'super lubricant renew.jpg',   'title' => __('site.about.superplasticizer')],
                ['img' => 'Gray stainless steel.jpg',    'title' => __('site.about.alkyd_undercoat')],
                ['img' => 'matte oily.jpg',              'title' => __('site.about.matte_alkyd')],
                ['img' => 'Ocher stainless steel.jpg',   'title' => __('site.about.alkyd_primer')],
                ['img' => 'plastic and half plastic.jpg','title' => __('site.about.emulsion_paint')],
                ['img' => 'polished oil.jpg',            'title' => __('site.about.gloss_varnish')],
                ['img' => 'shiny oily.jpg',              'title' => __('site.about.gloss_oil_paint')],
            ];
            @endphp

            {{-- Lightbox wrapper --}}
            <div x-data="{ active: null, src: '', title: '' }"
                 @keydown.escape.window="active = null">

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                    @foreach($standards as $i => $item)
                    <div class="group bg-white rounded-xl overflow-hidden shadow-sm
                                border border-[#778da9]/10 hover:border-[#415a77]/20
                                hover:shadow-md transition-all duration-300 cursor-pointer"
                         @click="active = {{ $i }}; src = '{{ asset('img/standards/' . $item['img']) }}'; title = '{{ $item['title'] }}'">
                        <div class="aspect-square bg-[#e0e1dd]/40 p-3 flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('img/standards/' . $item['img']) }}"
                                 alt="{{ $item['title'] }}"
                                 class="max-h-full max-w-full object-contain
                                        group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="px-3 py-2 border-t border-[#778da9]/10">
                            <p class="text-[11px] font-medium text-[#1b263b] text-center leading-snug">
                                {{ $item['title'] }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Lightbox --}}
                <div x-show="active !== null"
                     x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click.self="active = null"
                     class="fixed inset-0 z-[100] bg-[#0d1b2a]/90
                            flex flex-col items-center justify-center gap-4 p-6">

                    <button @click="active = null"
                            class="absolute top-4 end-4 w-10 h-10 rounded-full
                                   bg-[#e0e1dd]/10 hover:bg-[#e0e1dd]/20
                                   text-[#e0e1dd] flex items-center justify-center transition-colors"
                            aria-label="{{ __('site.common.close') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <img :src="src" :alt="title"
                         class="max-w-full max-h-[75vh] object-contain rounded-2xl bg-white p-6 shadow-2xl">

                    <p class="text-[#e0e1dd] text-sm font-medium" x-text="title"></p>

                </div>

            </div>
        </div>
    </section>

</div>
@endsection
