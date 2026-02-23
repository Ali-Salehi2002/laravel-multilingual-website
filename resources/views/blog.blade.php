@extends('layouts.app')

@section('content')
<div dir="rtl" class="bg-[#e0e1dd]">

    {{-- =============================================
         BREADCRUMB
         ============================================= --}}
    <div class="bg-[#1b263b]">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <nav class="flex items-center gap-2 text-xs text-[#778da9] flex-wrap">
                <a href="{{ url('/') }}" class="hover:text-[#e0e1dd] transition-colors">خانه</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">مقالات</span>
            </nav>
        </div>
    </div>


    {{-- =============================================
         PAGE HEADER
         ============================================= --}}
    <div class="max-w-7xl mx-auto px-6 pt-10 pb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1b263b]">مقالات</h1>
        <div class="w-10 h-1 bg-[#415a77] rounded-full mt-3"></div>
    </div>


    {{-- =============================================
         BLOG GRID
         ============================================= --}}
    <section class="max-w-7xl mx-auto px-6 pb-14">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($blogs as $blog)
            <a href="/blogs/{{ $blog->id }}"
               class="group flex flex-col bg-white rounded-2xl overflow-hidden
                      border border-[#778da9]/15 shadow-sm
                      hover:shadow-md hover:border-[#415a77]/30
                      transition-all duration-300">

                {{-- Image --}}
                <div class="overflow-hidden relative aspect-[16/10] bg-[#1b263b]">
                    <img src="{{ $blog->mainimg }}"
                         alt="{{ $blog->title }}"
                         class="w-full h-full object-cover opacity-90
                                group-hover:scale-105 group-hover:opacity-100
                                transition-all duration-500">

                    {{-- Date badge --}}
                    <span class="absolute bottom-3 right-3
                                 px-2.5 py-1 rounded-lg text-xs font-medium
                                 bg-[#1b263b]/80 text-[#e0e1dd] backdrop-blur-sm">
                        {{ jdate($blog->created_at)->format(' %d %B ') }}
                    </span>
                </div>

                {{-- Content --}}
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

                    {{-- Read more --}}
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

        {{-- Empty state --}}
        @if($blogs->isEmpty())
        <div class="text-center py-24 text-[#778da9]">
            <svg class="w-12 h-12 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-sm">هیچ مقاله‌ای یافت نشد</p>
        </div>
        @endif

        {{-- Pagination --}}
        @if($blogs->hasPages())
        <div class="mt-12 flex justify-center" dir="rtl">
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