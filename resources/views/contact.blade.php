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
            <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2">{{ __('site.nav.contact') }}</h1>
            <nav class="flex items-center justify-center gap-2 text-sm text-[#778da9]">
                <a href="{{ PublicSite::route('site.home') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.home') }}</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">{{ __('site.nav.contact') }}</span>
            </nav>
        </div>
    </section>

    {{-- ===== CONTACT INFO CARDS ===== --}}
    <section class="py-12 sm:py-16 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex flex-col items-center text-center p-8 rounded-xl bg-white shadow-md border border-[#778da9]/10 hover:shadow-lg hover:border-[#415a77]/20 transition-all duration-300">
                    <lord-icon src="https://cdn.lordicon.com/zzcjjxew.json" trigger="loop" delay="1000"
                               colors="primary:#1b263b,secondary:#778da9" style="width:50px;height:50px" class="mb-4"></lord-icon>
                    <h3 class="font-bold text-[#1b263b] mb-2">{{ __('site.common.address') }}</h3>
                    <p class="text-[#415a77] text-sm leading-relaxed">{{ __('site.contact.office_address') }}</p>
                </div>
                <div class="flex flex-col items-center text-center p-8 rounded-xl bg-white shadow-md border border-[#778da9]/10 hover:shadow-lg hover:border-[#415a77]/20 transition-all duration-300">
                    <lord-icon src="https://cdn.lordicon.com/diihvcfp.json" trigger="loop" delay="1000"
                               colors="primary:#1b263b" style="width:40px;height:40px" class="mb-4"></lord-icon>
                    <h3 class="font-bold text-[#1b263b] mb-2">{{ __('site.common.email') }}</h3>
                    <a href="mailto:peshrorss@yahoo.com" class="text-[#415a77] text-sm hover:text-[#1b263b] transition-colors">peshrorss@yahoo.com</a>
                </div>
                <div class="flex flex-col items-center text-center p-8 rounded-xl bg-white shadow-md border border-[#778da9]/10 hover:shadow-lg hover:border-[#415a77]/20 transition-all duration-300">
                    <lord-icon src="https://cdn.lordicon.com/ssvybplt.json" trigger="loop" delay="1000"
                               colors="primary:#1b263b" style="width:40px;height:40px" class="mb-4"></lord-icon>
                    <h3 class="font-bold text-[#1b263b] mb-2">{{ __('site.common.phone') }}</h3>
                    <a href="tel:07136470048" class="text-[#415a77] text-sm hover:text-[#1b263b] transition-colors" dir="ltr">07136470048 - 9</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== MAP & IMAGE ===== --}}
    <section class="py-12 sm:py-16 bg-[#d0d1cc]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-xl overflow-hidden shadow-xl border border-[#778da9]/10">
                    <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=52.48765468597413%2C29.630137049397625%2C52.49962806701661%2C29.635807024741126&amp;layer=transportmap&amp;marker=29.63297207696638%2C52.49364137649536"
                            class="w-full h-[355px] border-0"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="{{ __('site.contact.map_title') }}"></iframe>
                    <div class="p-4 bg-white">
                        <a href="https://www.openstreetmap.org/?mlat=29.63297&amp;mlon=52.49364#map=17/29.63297/52.49364&amp;layers=T"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 text-sm font-medium text-[#415a77] hover:text-[#1b263b] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            {{ __('site.contact.open_map') }}
                        </a>
                    </div>
                </div>
                <div class="rounded-xl overflow-hidden shadow-xl border border-[#778da9]/10">
                    <img src="{{ asset('img/DJI_0563.webp') }}"
                         alt="{{ __('site.contact.office_image') }}"
                         class="w-full h-[355px] object-cover">
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
