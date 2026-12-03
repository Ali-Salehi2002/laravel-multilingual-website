@use('App\Support\PublicSite')

<section class="relative py-16 bg-[#1b263b] overflow-hidden">
    <img src="{{ asset('img/breadcrumbs-bg.webp') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30">
    <div class="absolute inset-0 bg-[#1b263b]/80"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2" dir="auto">{{ $heading }}</h1>
        <nav class="flex flex-wrap items-center justify-center gap-2 text-sm text-[#778da9]">
            <a href="{{ PublicSite::route('site.home') }}" class="hover:text-[#e0e1dd] transition-colors">{{ __('site.nav.home') }}</a>
            <span>/</span>
            @isset($parentRoute)
                <a href="{{ PublicSite::route($parentRoute) }}" class="hover:text-[#e0e1dd] transition-colors">{{ $parentLabel }}</a>
                <span>/</span>
            @endisset
            <span class="text-[#e0e1dd]" dir="auto">{{ $heading }}</span>
        </nav>
    </div>
</section>
