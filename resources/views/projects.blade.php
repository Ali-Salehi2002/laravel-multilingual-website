@extends('layouts.app')

@use('App\Support\PublicSite')

@php
$categoryLabels = [
    'remodeling'   => __('site.projects.categories.remodeling'),
    'construction' => __('site.projects.categories.construction'),
    'repairs'      => __('site.projects.categories.repairs'),
];
@endphp

@section('content')
<div class="font-[vazirmatn,Vazirmatn,sans-serif]" x-data="{ activeFilter: '*' }">

    {{-- ===== BREADCRUMB ===== --}}
    <section class="relative py-16 bg-[#1b263b] overflow-hidden">
        <img src="{{ asset('img/breadcrumbs-bg.webp') }}"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-[#1b263b]/80"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2">{{ __('site.nav.projects') }}</h1>
            <nav class="flex items-center justify-center gap-2 text-sm text-[#778da9]">
                <a href="{{ PublicSite::route('site.home') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.home') }}</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">{{ __('site.nav.projects') }}</span>
            </nav>
        </div>
    </section>

    {{-- ===== PROJECTS + FILTERS ===== --}}
    <section class="py-12 sm:py-16 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            {{-- Filter tabs --}}
            <div class="flex flex-wrap justify-center gap-2 mb-10">
                <button @click="activeFilter = '*'"
                        :class="activeFilter === '*' ? 'bg-[#1b263b] text-[#e0e1dd]' : 'bg-white/80 text-[#415a77] hover:bg-[#1b263b]/10'"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors border border-[#778da9]/20">
                    {{ __('site.projects.all') }}
                </button>
                @foreach($categoryLabels as $slug => $label)
                <button @click="activeFilter = '{{ $slug }}'"
                        :class="activeFilter === '{{ $slug }}' ? 'bg-[#1b263b] text-[#e0e1dd]' : 'bg-white/80 text-[#415a77] hover:bg-[#1b263b]/10'"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors border border-[#778da9]/20">
                    {{ $label }}
                </button>
                @endforeach
            </div>

            {{-- Projects grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pinprojects as $project)
                <a x-show="activeFilter === '*' || activeFilter === '{{ $project->category }}'"
                   x-cloak
                   x-transition:enter="transition ease-out duration-200"
                   x-transition:enter-start="opacity-0"
                   x-transition:enter-end="opacity-100"
                   href="{{ PublicSite::route('site.project', ['project' => $project]) }}"
                   class="group block bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl
                          border border-[#778da9]/10 hover:border-[#415a77]/20 transition-all duration-300">
                    <div class="aspect-[4/3] bg-cover bg-center shrink-0"
                         style="background-image: url('{{ asset($project->mainimg) }}');"></div>
                    <div class="p-5">
                        <span class="text-xs font-medium text-[#415a77] uppercase tracking-wide">
                            {{ $categoryLabels[$project->category] ?? $project->category }}
                        </span>
                        <h3 class="mt-1.5 font-bold text-[#1b263b] group-hover:text-[#415a77] transition-colors line-clamp-2" dir="auto">
                            {{ $projectTranslations[$project->id]['title'] ?? $project->title }}
                        </h3>
                    </div>
                </a>
                @endforeach

                @foreach($projects as $project)
                <a x-show="activeFilter === '*' || activeFilter === '{{ $project->category }}'"
                   x-cloak
                   x-transition:enter="transition ease-out duration-200"
                   x-transition:enter-start="opacity-0"
                   x-transition:enter-end="opacity-100"
                   href="{{ PublicSite::route('site.project', ['project' => $project]) }}"
                   class="group block bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl
                          border border-[#778da9]/10 hover:border-[#415a77]/20 transition-all duration-300">
                    <div class="aspect-[4/3] bg-cover bg-center shrink-0"
                         style="background-image: url('{{ asset($project->mainimg) }}');"></div>
                    <div class="p-5">
                        <span class="text-xs font-medium text-[#415a77] uppercase tracking-wide">
                            {{ $categoryLabels[$project->category] ?? $project->category }}
                        </span>
                        <h3 class="mt-1.5 font-bold text-[#1b263b] group-hover:text-[#415a77] transition-colors line-clamp-2" dir="auto">
                            {{ $projectTranslations[$project->id]['title'] ?? $project->title }}
                        </h3>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- Pagination (for $projects only) --}}
            <div class="flex justify-center mt-10">
                {{ $projects->links() }}
            </div>
        </div>
    </section>

</div>
@endsection
