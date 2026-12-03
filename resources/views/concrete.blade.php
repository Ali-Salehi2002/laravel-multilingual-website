@extends('layouts.app')

@use('App\Support\PublicSite')

@section('content')
<div class="font-[vazirmatn,Vazirmatn,sans-serif]">

    {{-- ===== BREADCRUMB ===== --}}
    <section class="relative py-16 bg-[#1b263b] overflow-hidden">
        <img src="{{ asset('img/breadcrumbs-bg.webp') }}"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-[#1b263b]/80"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2">{{ __('site.concrete.heading') }}</h1>
            <nav class="flex items-center justify-center gap-2 text-sm text-[#778da9]">
                <a href="{{ PublicSite::route('site.home') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.home') }}</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">{{ __('site.nav.concrete') }}</span>
            </nav>
        </div>
    </section>

    {{-- ===== CONCRETE OVERVIEW ===== --}}
    <section class="py-16 sm:py-20 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
                <div class="lg:col-span-7">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#1b263b] mb-4">
                        {{ __('site.concrete.supply') }}
                    </h2>
                    <p class="text-[#415a77] leading-relaxed mb-4">
                        {{ __('site.concrete.intro') }}
                    </p>
                    <p class="text-[#415a77] leading-relaxed mb-6">
                        {{ __('site.concrete.advice') }}
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                        <div class="p-4 rounded-xl bg-[#d0d1cc]/60 border border-[#778da9]/20">
                            <h3 class="font-semibold text-[#1b263b] mb-2 text-sm sm:text-base">
                                {{ __('site.concrete.strength') }}
                            </h3>
                            <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                                {{ __('site.concrete.strength_detail') }}
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#d0d1cc]/60 border border-[#778da9]/20">
                            <h3 class="font-semibold text-[#1b263b] mb-2 text-sm sm:text-base">
                                {{ __('site.concrete.special_mixes') }}
                            </h3>
                            <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                                {{ __('site.concrete.special_mixes_detail') }}
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#d0d1cc]/60 border border-[#778da9]/20">
                            <h3 class="font-semibold text-[#1b263b] mb-2 text-sm sm:text-base">
                                {{ __('site.concrete.quality') }}
                            </h3>
                            <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                                {{ __('site.concrete.quality_detail') }}
                            </p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#d0d1cc]/60 border border-[#778da9]/20">
                            <h3 class="font-semibold text-[#1b263b] mb-2 text-sm sm:text-base">
                                {{ __('site.concrete.support') }}
                            </h3>
                            <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                                {{ __('site.concrete.support_detail') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ PublicSite::route('client_orders.create') }}"
                           class="inline-flex items-center px-6 py-3 rounded-lg bg-[#1b263b] text-[#e0e1dd] text-sm font-semibold shadow-sm hover:bg-[#0d1b2a] active:scale-95 transition-all duration-150">
                            {{ __('site.concrete.order') }}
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
                    {{ __('site.concrete.applications') }}
                </h2>
                <p class="text-[#415a77] text-sm sm:text-base max-w-2xl mx-auto">
                    {{ __('site.concrete.applications_intro') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/15 p-5 flex flex-col gap-3">
                    <h3 class="font-semibold text-[#1b263b] text-sm sm:text-base">
                        {{ __('site.concrete.structures') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                        {{ __('site.concrete.structures_detail') }}
                    </p>
                </div>
                <div class="bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/15 p-5 flex flex-col gap-3">
                    <h3 class="font-semibold text-[#1b263b] text-sm sm:text-base">
                        {{ __('site.concrete.paving') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                        {{ __('site.concrete.paving_detail') }}
                    </p>
                </div>
                <div class="bg-[#e0e1dd] rounded-xl shadow-sm border border-[#778da9]/15 p-5 flex flex-col gap-3">
                    <h3 class="font-semibold text-[#1b263b] text-sm sm:text-base">
                        {{ __('site.concrete.environment') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-[#415a77] leading-relaxed">
                        {{ __('site.concrete.environment_detail') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

