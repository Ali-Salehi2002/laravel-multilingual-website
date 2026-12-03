@extends('layouts.app')

@use('App\Support\PublicSite')

@php
    $categoryLabels = [
        'remodeling'   => __('site.projects.categories.remodeling'),
        'construction' => __('site.projects.categories.construction'),
        'repairs'      => __('site.projects.categories.repairs'),
    ];

    $galleryImages = $project->images
        ? $project->images->pluck('path')->filter()->map(fn ($path) => asset($path))->values()->all()
        : [];

    $extraCount = count($galleryImages);
@endphp

@section('content')
<div class="bg-[#e0e1dd]">

    {{-- BREADCRUMB --}}
    <div class="bg-[#1b263b]">
        <div class="max-w-5xl mx-auto px-6 py-4">
            <nav class="flex items-center gap-2 text-xs text-[#778da9] flex-wrap">
                <a href="{{ PublicSite::route('site.home') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.home') }}</a>
                <span>/</span>
                <a href="{{ PublicSite::route('site.projects') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.projects') }}</a>
                <span>/</span>
                <span class="text-[#e0e1dd]" dir="auto">{{ $projectTitle }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 py-8 space-y-6">

        {{-- ===== TITLE + INFO BAR — side by side ===== --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

            <h1 class="text-xl sm:text-2xl font-extrabold text-[#1b263b] leading-snug flex-1" dir="auto">
                {{ $projectTitle }}
            </h1>

            <div class="flex flex-wrap items-center gap-2 sm:justify-end shrink-0">

                <span class="inline-flex items-center px-3 py-1.5 rounded-lg
                             bg-[#1b263b] text-[#e0e1dd] text-xs font-semibold">
                    {{ $categoryLabels[$project->category] ?? $project->category }}
                </span>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold
                             {{ $project->status
                                ? 'bg-emerald-100 text-emerald-700 border border-emerald-200'
                                : 'bg-[#778da9]/15 text-[#415a77] border border-[#778da9]/20' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $project->status ? 'bg-emerald-500' : 'bg-[#415a77]' }}"></span>
                    {{ $project->status ? __('site.projects.in_progress') : __('site.projects.completed') }}
                </span>

                @if($project->year || $project->month)
                <span class="px-3 py-1.5 rounded-lg text-xs font-semibold
                             bg-[#778da9]/15 text-[#415a77] border border-[#778da9]/20">
                    {{ $project->year }}{{ $project->month ? '/' . $project->month : '' }}
                </span>
                @endif

                @if($project->client)
                <span class="px-3 py-1.5 rounded-lg text-xs font-semibold
                             bg-[#778da9]/15 text-[#415a77] border border-[#778da9]/20" dir="auto">
                    {{ $translation['client'] ?? $project->client }}
                </span>
                @endif

            </div>
        </div>


        {{-- ===== UNIFIED CARD — image block + description seamlessly connected ===== --}}
        <div x-data="{
                active: null,
                images: @js($galleryImages),
                open(i)  { this.active = i },
                close()  { this.active = null },
                prev()   { this.active = this.active === 0 ? this.images.length - 1 : this.active - 1 },
                next()   { this.active = this.active === this.images.length - 1 ? 0 : this.active + 1 }
             }"
             @keydown.escape.window="close()"
             @keydown.arrow-left.window="active !== null && {{ app()->isLocale('en') ? 'prev()' : 'next()' }}"
             @keydown.arrow-right.window="active !== null && {{ app()->isLocale('en') ? 'next()' : 'prev()' }}"
             class="bg-white rounded-2xl shadow-sm border border-[#778da9]/15 overflow-hidden">

            {{-- Dark image area --}}
            @if($project->mainimg || $extraCount > 0)
            <div class="bg-[#1b263b]">

                @if($project->mainimg)
                <div class="flex items-center justify-center px-8 pt-6 pb-4">
                    <img src="{{ asset($project->mainimg) }}"
                         alt="{{ $projectTitle }}"
                         class="max-h-[260px] w-auto max-w-full object-contain rounded-lg">
                </div>
                @endif

                @if($extraCount > 0)
                <div class="{{ $project->mainimg ? 'border-t border-[#415a77]/20' : '' }} px-6 py-4">
                    <p class="text-[#778da9] text-xs mb-3">
                        {{ trans_choice('site.projects.gallery', $extraCount) }}
                    </p>
                    <div class="grid gap-2
                                {{ $extraCount === 1 ? 'grid-cols-1 max-w-xs' : '' }}
                                {{ $extraCount === 2 ? 'grid-cols-2' : '' }}
                                {{ $extraCount >= 3 ? 'grid-cols-3 sm:grid-cols-4' : '' }}">
                        @foreach($galleryImages as $i => $img)
                        <div class="group overflow-hidden rounded-lg border border-[#415a77]/20
                                    hover:border-[#415a77]/70 cursor-pointer transition-all duration-300"
                             @click="open({{ $i }})">
                            <img src="{{ $img }}"
                                 alt="{{ __('site.projects.image', ['number' => $i + 1]) }}"
                                 class="w-full aspect-video object-cover opacity-75
                                        group-hover:opacity-100 group-hover:scale-105
                                        transition-all duration-300">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
            @endif

            {{-- Description flows directly below — no gap, same card --}}
            <div class="p-6 sm:p-8">
                <div class="prose prose-sm max-w-none text-[#415a77] leading-relaxed
                            prose-headings:text-[#1b263b] prose-headings:font-bold
                            prose-a:text-[#415a77] prose-strong:text-[#1b263b]
                            prose-img:rounded-xl prose-img:max-w-full prose-img:h-auto" dir="auto">
                    {!! str_replace('&nbsp;', ' ', $translation['description'] ?? $project->description) !!}
                </div>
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
                 @click.self="close()"
                 class="fixed inset-0 z-[100] bg-[#0d1b2a]/95
                        flex items-center justify-center p-4">

                <button type="button" @click="close()" aria-label="{{ __('site.common.close') }}"
                        class="absolute top-4 end-4 w-10 h-10 rounded-full
                               bg-[#e0e1dd]/10 hover:bg-[#e0e1dd]/20
                               text-[#e0e1dd] flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                @if($extraCount > 1)
                <button type="button" @click="prev()" aria-label="{{ __('site.common.previous') }}"
                        class="absolute start-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full
                               bg-[#e0e1dd]/10 hover:bg-[#e0e1dd]/20 text-[#e0e1dd]
                               flex items-center justify-center transition-colors z-10">
                    <svg class="w-5 h-5 ltr:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
                <button type="button" @click="next()" aria-label="{{ __('site.common.next') }}"
                        class="absolute end-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full
                               bg-[#e0e1dd]/10 hover:bg-[#e0e1dd]/20 text-[#e0e1dd]
                               flex items-center justify-center transition-colors z-10">
                    <svg class="w-5 h-5 ltr:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5l-7 7 7 7"/>
                    </svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 text-[#778da9] text-xs">
                    <span x-text="active !== null ? (active + 1) + ' / ' + images.length : ''"></span>
                </div>
                @endif

                <template x-if="active !== null">
                    <img :src="images[active]"
                         :alt="@js(__('site.projects.image')).replace(':number', active + 1)"
                         class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl">
                </template>

            </div>

        </div>

    </div>
</div>
@endsection
