<!DOCTYPE html>
@php
    $isEnglish = app()->isLocale('en');
    $alternateLanguage = $isEnglish ? 'fa' : 'en';
    $alternateUrl = \App\Support\PublicSite::alternateUrl(request());
@endphp
<html lang="{{ $isEnglish ? 'en' : 'fa' }}" dir="{{ $isEnglish ? 'ltr' : 'rtl' }}" data-theme="pishro">
<head>
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WZCBY0VDRD"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-WZCBY0VDRD');
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {!! SEO::generate(true) !!}

    @if ($alternateUrl)
        <link rel="alternate" hreflang="{{ app()->getLocale() }}" href="{{ request()->fullUrl() }}">
        <link rel="alternate" hreflang="{{ $alternateLanguage }}" href="{{ $alternateUrl }}">
    @endif

    <link id="favicon" href="/img/icon/prss-light.png" rel="icon">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('/img/icon/small-icon.png') }}">

    <script src="https://cdn.lordicon.com/bhenfmcm.js" defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-[#e0e1dd] text-[#1b263b] antialiased">

    @include('partials._header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials._footer')

    {{-- Scroll to top — dark bg → light icon ✓ --}}
    <button x-data="{ show: false }"
            x-init="window.addEventListener('scroll', () => { show = window.scrollY > 400 })"
            x-show="show"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="fixed bottom-6 end-6 z-50
                   w-10 h-10 rounded-full
                   bg-[#1b263b] text-[#e0e1dd]
                   shadow-lg hover:bg-[#0d1b2a]
                   active:scale-90
                   flex items-center justify-center
                   transition-all duration-150"
            aria-label="{{ __('site.common.back_to_top') }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    <script>
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.getElementById('favicon').href = '/img/icon/prss-dark.png';
        }
    </script>

    @stack('scripts')
</body>
</html>
