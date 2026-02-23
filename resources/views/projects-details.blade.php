@extends('layouts.app')

@php
    $categoryLabels = [
        'remodeling'   => 'عملیات خاکی',
        'construction' => 'عملیات سیویل',
        'repairs'      => 'تعمیرات تخصصی',
        'design'       => 'تولید مواد شیمیایی',
    ];

    $extraImages = array_values(array_filter([
        $project->secondimg ?? null,
        $project->thirdimg  ?? null,
        $project->forthimg  ?? null,
    ]));

    $extraCount = count($extraImages);
@endphp

@section('content')
<div dir="rtl" class="bg-[#e0e1dd]">

    {{-- =============================================
         BREADCRUMB
         ============================================= --}}
    <div class="bg-[#1b263b]">
        <div class="max-w-5xl mx-auto px-6 py-4">
            <nav class="flex items-center gap-2 text-xs text-[#778da9] flex-wrap">
                <a href="{{ url('/') }}" class="hover:text-[#e0e1dd] transition-colors">خانه</a>
                <span>/</span>
                <a href="{{ url('/projects') }}" class="hover:text-[#e0e1dd] transition-colors">پروژه‌ها</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">{{ $project->title }}</span>
            </nav>
        </div>
    </div>


    <div class="max-w-5xl mx-auto px-6 py-10 sm:py-14 space-y-8">

        {{-- ===== TITLE ===== --}}
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1b263b]">
            {{ $project->title }}
        </h1>

        {{-- ===== INFO BAR ===== --}}
        <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm
                    border-y border-[#778da9]/20 py-4">

            <div class="flex items-center gap-2">
                <span class="text-[#778da9] text-xs">دسته‌بندی</span>
                <span class="font-semibold text-[#1b263b]">
                    {{ $categoryLabels[$project->category] ?? $project->category }}
                </span>
            </div>

            <span class="text-[#778da9]/30 hidden sm:inline">|</span>

            <div class="flex items-center gap-2">
                <span class="text-[#778da9] text-xs">وضعیت</span>
                <span class="inline-flex items-center gap-1.5 font-semibold
                             {{ $project->status ? 'text-emerald-600' : 'text-[#415a77]' }}">
                    <span class="w-1.5 h-1.5 rounded-full
                                 {{ $project->status ? 'bg-emerald-500' : 'bg-[#415a77]' }}"></span>
                    {{ $project->status ? 'در حال اجرا' : 'به اتمام رسیده' }}
                </span>
            </div>

            @if($project->year || $project->month)
            <span class="text-[#778da9]/30 hidden sm:inline">|</span>
            <div class="flex items-center gap-2">
                <span class="text-[#778da9] text-xs">تاریخ</span>
                <span class="font-semibold text-[#1b263b]">
                    {{ $project->year }}{{ $project->month ? '/' . $project->month : '' }}
                </span>
            </div>
            @endif

            @if($project->client)
            <span class="text-[#778da9]/30 hidden sm:inline">|</span>
            <div class="flex items-center gap-2">
                <span class="text-[#778da9] text-xs">کارفرما</span>
                <span class="font-semibold text-[#1b263b]">{{ $project->client }}</span>
            </div>
            @endif

        </div>


        {{-- =============================================
             IMAGE BLOCK — main image + thumbnails + lightbox
             all in one unified dark card
             ============================================= --}}
        @if($project->mainimg || $extraCount > 0)
        <div x-data="{
                active: null,
                images: {{ json_encode($extraImages) }},
                open(i)  { this.active = i },
                close()  { this.active = null },
                prev()   { this.active = this.active === 0 ? this.images.length - 1 : this.active - 1 },
                next()   { this.active = this.active === this.images.length - 1 ? 0 : this.active + 1 }
             }"
             @keydown.escape.window="close()"
             @keydown.arrow-left.window="active !== null && prev()"
             @keydown.arrow-right.window="active !== null && next()"
             class="bg-[#1b263b] rounded-2xl border border-[#415a77]/20 overflow-hidden">

            {{-- Main image --}}
            @if($project->mainimg)
            <div class="flex items-center justify-center p-6 sm:p-10">
                <img src="{{ $project->mainimg }}"
                     alt="{{ $project->title }}"
                     class="max-h-[420px] w-auto max-w-full object-contain rounded-xl">
            </div>
            @endif

            {{-- Thumbnail strip — only if extra images exist --}}
            @if($extraCount > 0)
            <div class="border-t border-[#415a77]/20 px-6 py-5">

                <p class="text-[#778da9] text-xs mb-4">
                    {{ $extraCount }} تصویر دیگر — برای بزرگ‌نمایی کلیک کنید
                </p>

                <div class="grid gap-3
                            {{ $extraCount === 1 ? 'grid-cols-1 max-w-xs' : '' }}
                            {{ $extraCount === 2 ? 'grid-cols-2' : '' }}
                            {{ $extraCount >= 3 ? 'grid-cols-2 sm:grid-cols-3' : '' }}">

                    @foreach($extraImages as $i => $img)
                    <div class="group overflow-hidden rounded-lg border border-[#415a77]/20
                                hover:border-[#415a77]/70 cursor-pointer transition-all duration-300"
                         @click="open({{ $i }})">
                        <img src="{{ $img }}"
                             alt="تصویر {{ $i + 1 }}"
                             class="w-full aspect-video object-cover opacity-80
                                    group-hover:opacity-100 group-hover:scale-105
                                    transition-all duration-300">
                    </div>
                    @endforeach

                </div>
            </div>
            @endif

            {{-- Lightbox --}}
            <div x-show="active !== null"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click.self="close()"
                 class="fixed inset-0 z-[100] bg-[#0d1b2a]/95
                        flex items-center justify-center p-4">

                <button @click="close()"
                        class="absolute top-4 left-4 w-10 h-10 rounded-full
                               bg-[#e0e1dd]/10 hover:bg-[#e0e1dd]/20
                               text-[#e0e1dd] flex items-center justify-center transition-colors"
                        aria-label="بستن">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                @if($extraCount > 1)
                <button @click="prev()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full
                               bg-[#e0e1dd]/10 hover:bg-[#e0e1dd]/20 text-[#e0e1dd]
                               flex items-center justify-center transition-colors z-10"
                        aria-label="قبلی">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
                <button @click="next()"
                        class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full
                               bg-[#e0e1dd]/10 hover:bg-[#e0e1dd]/20 text-[#e0e1dd]
                               flex items-center justify-center transition-colors z-10"
                        aria-label="بعدی">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5l-7 7 7 7"/>
                    </svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 text-[#778da9] text-xs">
                    <span x-text="active !== null ? (active + 1) + ' / ' + images.length : ''"></span>
                </div>
                @endif

                <template x-if="active !== null">
                    <img :src="images[active]"
                         :alt="'تصویر ' + (active + 1)"
                         class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl">
                </template>

            </div>
            {{-- end lightbox --}}

        </div>
        @endif
        {{-- end image block --}}


        {{-- =============================================
             DESCRIPTION
             ============================================= --}}
        <div class="bg-white rounded-2xl shadow-sm border border-[#778da9]/15 p-6 sm:p-10">
            <div class="prose prose-sm sm:prose max-w-none text-[#415a77] leading-relaxed
                        prose-headings:text-[#1b263b] prose-headings:font-bold
                        prose-a:text-[#415a77] prose-strong:text-[#1b263b]
                        prose-img:rounded-xl prose-img:max-w-full prose-img:h-auto">
                {!! str_replace('&nbsp;', ' ', $project->description) !!}
            </div>
        </div>

    </div>

</div>
@endsection