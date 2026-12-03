@extends('layouts.app')

@use('App\Support\PublicSite')

@section('content')
<div class="bg-[#e0e1dd]">

    {{-- =============================================
         HERO / BREADCRUMB + SEARCH
         ============================================= --}}
    <section class="relative py-10 sm:py-12 bg-[#1b263b] overflow-hidden">
        <img src="{{ asset('img/breadcrumbs-bg.webp') }}"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-[#1b263b]/80"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="text-center lg:text-start">
                    <nav class="flex items-center justify-center lg:justify-start gap-2 text-xs sm:text-sm text-[#778da9] mb-3 flex-wrap">
                        <a href="{{ PublicSite::route('site.home') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.home') }}</a>
                        <span>/</span>
                        <span class="text-[#e0e1dd]">{{ __('site.nav.blogs') }}</span>
                    </nav>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2">
                        {{ __('site.blogs.heading') }}
                    </h1>
                    <p class="text-[11px] sm:text-xs text-[#adb5bd] max-w-xl mx-auto lg:mx-0">
                        {{ __('site.blogs.intro') }}
                    </p>
                </div>

                <form method="GET"
                    action="{{ PublicSite::route('site.blogs') }}"
                    class="w-full lg:max-w-md
                            bg-[#0d1b2a]/70
                            rounded-2xl
                            border border-[#415a77]/40
                            p-4 sm:p-5
                            backdrop-blur
                            shadow-lg">

                    <label class="block text-xs font-medium text-[#e0e1dd] mb-3">
                        {{ __('site.blogs.search_label') }}
                    </label>

                    <div class="flex flex-col sm:flex-row gap-3">

                        <input
                            type="text"
                            name="q"
                            dir="auto"
                            value="{{ request('q') }}"
                            placeholder="{{ __('site.blogs.search_hint') }}"
                            class="w-full
                                rounded-xl
                                bg-[#e0e1dd]
                                px-4 py-3
                                text-sm text-[#1b263b]
                                placeholder:text-[#778da9]
                                focus:outline-none
                                focus:ring-2
                                focus:ring-[#e0e1dd]
                                transition">

                        <button
                            type="submit"
                            class="w-full sm:w-auto
                                min-h-[44px]
                                px-6
                                rounded-xl
                                text-sm font-semibold
                                bg-[#e0e1dd]
                                text-[#1b263b]
                                hover:bg-white
                                active:scale-95
                                transition-all">
                            {{ __('site.blogs.search') }}
                        </button>

                    </div>

                    @if(request('q'))
                        <p class="mt-3 text-xs text-[#adb5bd]">
                            {{ __('site.blogs.results') }}
                            <bdi class="font-semibold text-[#e0e1dd]">
                                "{{ request('q') }}"
                            </bdi>
                        </p>
                    @endif
                </form>
            </div>
        </div>
    </section>


    {{-- =============================================
         BLOG GRID
         ============================================= --}}
    <section class="max-w-7xl mx-auto px-6 pt-8 pb-14">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($blogs as $blog)
            <a href="{{ PublicSite::route('site.blog', ['blog' => $blog]) }}"
               class="group flex flex-col bg-white rounded-2xl overflow-hidden
                      border border-[#778da9]/15 shadow-sm
                      hover:shadow-md hover:border-[#415a77]/30
                      transition-all duration-300">

                {{-- Image --}}
                <div class="overflow-hidden relative aspect-[16/10] bg-[#1b263b]">
                    <img src="{{ asset($blog->mainimg) }}"
                         alt="{{ $blogTranslations[$blog->id]['title'] ?? $blog->title }}"
                         class="w-full h-full object-cover opacity-90
                                group-hover:scale-105 group-hover:opacity-100
                                transition-all duration-500">

                    {{-- Date badge --}}
                    <span class="absolute bottom-3 start-3
                                 px-2.5 py-1 rounded-lg text-xs font-medium
                                 bg-[#1b263b]/80 text-[#e0e1dd] backdrop-blur-sm">
                        {{ PublicSite::articleDate($blog->created_at) }}
                    </span>
                </div>

                {{-- Content --}}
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

                    {{-- Read more --}}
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

        {{-- Empty state --}}
        @if($blogs->isEmpty())
        <div class="text-center py-24 text-[#778da9]">
            <svg class="w-12 h-12 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            @if(request('q'))
                <p class="text-sm">{{ __('site.blogs.no_matches', ['query' => request('q')]) }}</p>
            @else
                <p class="text-sm">{{ __('site.blogs.empty') }}</p>
            @endif
        </div>
        @endif

        {{-- Pagination --}}
        @if($blogs->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $blogs->links() }}
        </div>
        @endif

    </section>

</div>
@endsection

@push('styles')
<style>
    /* Style Laravel pagination to match the palette */
    nav[role="navigation"] span[aria-current="page"] span,
    nav[role="navigation"] span[aria-current="page"] {
        background-color: #1b263b !important;
        color: #e0e1dd !important;
        border-color: #1b263b !important;
        border-radius: 0.5rem;
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
    }
    nav[role="navigation"] a {
        color: #415a77;
        border-color: #778da9;
        border-radius: 0.5rem;
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        transition: all 0.15s;
    }
    nav[role="navigation"] a:hover {
        background-color: #1b263b;
        color: #e0e1dd;
        border-color: #1b263b;
    }
    nav[role="navigation"] svg {
        width: 1rem;
        height: 1rem;
    }
</style>
@endpush
