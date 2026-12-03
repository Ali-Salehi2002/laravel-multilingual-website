@use('App\Support\PublicSite')

<header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-[#e0e1dd] shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16 gap-4">
            <a href="{{ PublicSite::route('site.home') }}" class="shrink-0">
                <img src="/img/icon/prss-dark.png" alt="{{ __('site.company') }}" class="h-10 w-auto object-contain">
            </a>

            <nav aria-label="{{ __('site.nav.menu') }}" class="hidden lg:flex items-center gap-0.5 text-sm font-medium flex-1 justify-center">
                @foreach (PublicSite::NAVIGATION as $route => $label)
                    <a href="{{ PublicSite::route($route) }}"
                       @if (request()->routeIs($route, 'en.'.$route)) aria-current="page" @endif
                       @class([
                           'px-3 py-2 rounded-lg whitespace-nowrap transition-colors',
                           'text-[#1b263b] bg-[#1b263b]/10 font-semibold' => request()->routeIs($route, 'en.'.$route),
                           'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/10' => !request()->routeIs($route, 'en.'.$route),
                       ])>
                        {{ __('site.nav.'.$label) }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @if ($alternateUrl)
                    <a href="{{ $alternateUrl }}" lang="{{ $alternateLanguage }}" hreflang="{{ $alternateLanguage }}"
                       class="inline-flex items-center min-h-10 rounded-lg px-3 border border-[#415a77]/40 text-[#1b263b]
                              text-sm font-semibold hover:bg-[#1b263b]/10 transition-colors">
                        {{ $isEnglish ? 'فارسی' : 'English' }}
                    </a>
                @endif

                <a href="{{ PublicSite::route('client_orders.create') }}"
                   class="hidden lg:inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-semibold
                          bg-[#1b263b] text-[#e0e1dd] shadow-sm hover:bg-[#0d1b2a] transition-colors">
                    {{ __('site.nav.order') }}
                </a>

                <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()"
                        aria-controls="public-mobile-menu" aria-label="{{ __('site.nav.toggle_menu') }}"
                        class="lg:hidden w-10 h-10 flex items-center justify-center rounded-lg text-[#415a77] hover:bg-[#1b263b]/10 transition-colors">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="public-mobile-menu" x-show="mobileOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="lg:hidden border-t border-[#778da9]/20 bg-[#e0e1dd] px-4 py-3">
        <nav aria-label="{{ __('site.nav.menu') }}" class="flex flex-col gap-1 text-sm font-medium">
            @foreach (PublicSite::NAVIGATION as $route => $label)
                <a href="{{ PublicSite::route($route) }}"
                   @if (request()->routeIs($route, 'en.'.$route)) aria-current="page" @endif
                   @class([
                       'px-3 py-2.5 rounded-lg transition-colors',
                       'text-[#1b263b] bg-[#1b263b]/10 font-semibold' => request()->routeIs($route, 'en.'.$route),
                       'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/10' => !request()->routeIs($route, 'en.'.$route),
                   ])>
                    {{ __('site.nav.'.$label) }}
                </a>
            @endforeach

            <div class="mt-2 pt-2 border-t border-[#778da9]/20">
                <a href="{{ PublicSite::route('client_orders.create') }}"
                   class="block px-3 py-2.5 rounded-lg text-center font-semibold bg-[#1b263b] text-[#e0e1dd] hover:bg-[#0d1b2a] transition-colors">
                    {{ __('site.nav.order') }}
                </a>
            </div>
        </nav>
    </div>
</header>
