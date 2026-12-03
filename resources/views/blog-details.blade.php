@extends('layouts.app')

@use('App\Support\PublicSite')

@section('content')
<div>

    {{-- ===== BREADCRUMB / HERO ===== --}}
    <section class="py-8 sm:py-10 bg-[#1b263b]">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-[11px] sm:text-xs text-[#778da9] mb-2">
                <a href="{{ PublicSite::route('site.home') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.home') }}</a>
                <span class="mx-2">/</span>
                <a href="{{ PublicSite::route('site.blogs') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.blogs') }}</a>
                <span class="mx-2">/</span>
                <span class="text-[#e0e1dd]">{{ __('site.blogs.details') }}</span>
            </p>

            <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-[#e0e1dd] leading-snug" dir="auto">
                {{ $blogTitle }}
            </h1>

            <div class="mt-3 flex items-center justify-center gap-3 text-[11px] sm:text-xs text-[#778da9] flex-wrap">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-[#0d1b2a]/60">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-[#e0e1dd]">
                        {{ PublicSite::articleDate($blog->created_at, withYear: true) }}
                    </span>
                </span>
            </div>
        </div>
    </section>

    {{-- ===== CONTENT ===== --}}
    <section class="py-12 sm:py-16 bg-[#e0e1dd]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

                {{-- Main article --}}
                <article class="lg:col-span-8">
                    <div class="bg-white rounded-2xl shadow-sm border border-[#778da9]/15 overflow-hidden">
                        <div class="bg-[#1b263b] overflow-hidden max-h-[280px]">
                            <img src="{{ asset($blog->mainimg) }}"
                                 alt="{{ $blogTitle }}"
                                 class="w-full h-full object-cover opacity-95">
                        </div>

                        <div class="p-6 sm:p-8">
                            @if(!empty($blog->minidescription))
                                <div class="mb-6 p-4 rounded-xl bg-[#d0d1cc]/50 border border-[#778da9]/20">
                                    <p class="text-[#415a77] leading-7 text-sm sm:text-base" dir="auto">
                                        {{ $translation['minidescription'] ?? $blog->minidescription }}
                                    </p>
                                </div>
                            @endif

                            <div class="prose prose-slate max-w-none removeal leading-8 prose-img:rounded-xl prose-table:border prose-table:border-[#778da9]/30" id="blogContent" dir="auto">
                                {!! $translation['description'] ?? $blog->description !!}
                            </div>

                            <div class="mt-10 pt-6 border-t border-[#778da9]/15"></div>
                        </div>
                    </div>
                </article>

                {{-- Sidebar --}}
                <aside class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-[#778da9]/15 p-6">
                        <h2 class="font-bold text-[#1b263b] mb-3">{{ __('site.concrete.order') }}</h2>
                        <p class="text-sm text-[#415a77] leading-7 mb-4">
                            {{ __('site.blogs.order_help') }}
                        </p>
                        <div class="flex flex-col gap-3">
                            <a href="{{ PublicSite::route('client_orders.create') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-[#1b263b] text-[#e0e1dd] text-sm font-semibold hover:bg-[#0d1b2a] active:scale-95 transition-all duration-150">
                                {{ __('site.nav.order') }}
                            </a>
                            <a href="tel:07136470048"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-lg border border-[#1b263b]/40 text-[#1b263b] text-sm font-semibold hover:bg-[#1b263b]/5 active:scale-95 transition-all duration-150"
                               dir="ltr">
                                07136470048 - 9
                            </a>
                        </div>
                    </div>

                    @if(isset($relatedBlogs) && $relatedBlogs->count())
                        <div class="bg-white rounded-2xl shadow-sm border border-[#778da9]/15 p-6">
                            <h2 class="font-bold text-[#1b263b] mb-4">{{ __('site.blogs.related') }}</h2>

                            <div class="space-y-4">
                                @foreach($relatedBlogs as $item)
                                    <a href="{{ PublicSite::route('site.blog', ['blog' => $item]) }}"
                                       class="group flex gap-3 rounded-xl p-2 hover:bg-[#d0d1cc]/40 transition-colors">
                                        <div class="w-20 h-16 rounded-lg overflow-hidden bg-[#1b263b] shrink-0">
                                            <img src="{{ asset($item->mainimg) }}"
                                                 alt="{{ $relatedTranslations[$item->id]['title'] ?? $item->title }}"
                                                 class="w-full h-full object-cover opacity-95 group-hover:opacity-100 transition-opacity">
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-[#1b263b] group-hover:text-[#415a77] transition-colors line-clamp-2" dir="auto">
                                                {{ $relatedTranslations[$item->id]['title'] ?? $item->title }}
                                            </p>
                                            <p class="text-xs text-[#778da9] mt-1">
                                                {{ PublicSite::articleDate($item->created_at) }}
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>

            </div>
        </div>
    </section>

</div>

@endsection

@push('styles')
<style>
  #blogContent h1,
  #blogContent h2,
  #blogContent h3,
  #blogContent h4 {
    margin-top: 1.75rem;
    margin-bottom: 0.75rem;
    font-weight: 700;
    color: #1b263b;
  }
  #blogContent p {
    margin-top: 0.5rem;
    margin-bottom: 0.5rem;
    line-height: 2.1;
    color: #1b263b;
  }
  #blogContent ul,
  #blogContent ol {
    margin-top: 0.5rem;
    margin-bottom: 0.75rem;
    padding-inline-start: 1.25rem;
  }
  #blogContent ul li,
  #blogContent ol li {
    margin-bottom: 0.35rem;
  }
  #blogContent hr {
    margin-top: 1.75rem;
    margin-bottom: 1.75rem;
    border: 0;
    border-top: 1px solid rgba(119, 141, 169, 0.4);
  }
  #blogContent table {
    border-collapse: collapse;
    margin-top: 1rem;
    margin-bottom: 1.5rem;
    font-size: 0.875rem;
  }
  #blogContent table th,
  #blogContent table td {
    padding: 0.5rem 0.75rem;
    border: 1px solid rgba(119, 141, 169, 0.5);
    text-align: center;
  }
  #blogContent strong {
    font-weight: 700;
    color: #1b263b;
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const removeal = document.querySelector('.removeal');
  if (removeal) {
    removeal.innerHTML = removeal.innerHTML.replace(/&nbsp;/g, ' ');
  }

  const container = document.getElementById('blogContent');
  if (container) {
    container.querySelectorAll('img').forEach(img => {
      img.classList.add('w-full', 'h-auto', 'rounded-xl', 'my-4');
      img.removeAttribute('width');
      img.removeAttribute('height');
      img.style.maxWidth = '100%';
    });
    container.querySelectorAll('video, iframe').forEach(el => {
      el.classList.add('w-full', 'h-auto', 'rounded-xl', 'my-4');
    });
    container.querySelectorAll('table').forEach(table => {
      table.classList.add('block', 'w-full', 'overflow-x-auto');
    });
  }
});
</script>
@endpush
