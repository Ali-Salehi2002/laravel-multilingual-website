<header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-[#e0e1dd] shadow-sm" dir="rtl">

    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16 gap-6">

            {{-- ===== LOGO ===== --}}
            <a href="{{ url('/') }}" class="shrink-0">
                <img src="/img/icon/prss-dark.png"
                     alt="پیشرو راه صنعت ساحل"
                     class="h-10 w-auto object-contain">
            </a>

            {{-- ===== DESKTOP NAV ===== --}}
            <nav class="hidden lg:flex items-center gap-0.5 text-sm font-medium flex-1 justify-center">

                <a href="{{ url('/') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-200
                          {{ request()->is('/') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">
                    خانه
                </a>
               
                <a href="{{ url('projects') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-200
                          {{ request()->is('projects') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">پروژه ها</a>

                <a href="{{ url('blogs') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-200
                          {{ request()->is('blogs') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}"> مقالات </a>

                <a href="{{ url('concrete') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-200
                          {{ request()->is('concrete') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}"> بتن </a>

                <a href="{{ url('/about') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-200
                          {{ request()->is('about') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">درباره ما</a>

                <a href="{{ url('contact') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-200
                          {{ request()->is('contact') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">تماس با ما</a>

            </nav>

            {{-- ===== CTA + HAMBURGER ===== --}}
            <div class="flex items-center gap-3 shrink-0">

                {{-- Dark bg (#1b263b) → light text (#e0e1dd) ✓ --}}
                <a href="{{ url('client_orders/create') }}"
                   class="hidden lg:inline-flex items-center px-5 py-2.5
                          bg-[#1b263b] text-[#e0e1dd] text-sm font-semibold
                          rounded-lg shadow-sm
                          hover:bg-[#0d1b2a]
                          active:scale-95 transition-all duration-150">
                    ثبت سفارش
                </a>

                <button @click="mobileOpen = !mobileOpen"
                        class="lg:hidden w-9 h-9 flex items-center justify-center rounded-lg text-[#415a77] hover:bg-[#1b263b]/10 transition-colors"
                        aria-label="toggle menu">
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

    {{-- ===== MOBILE MENU ===== --}}
    <div x-show="mobileOpen" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="lg:hidden border-t border-[#778da9]/20 bg-[#e0e1dd] px-4 py-3"
        dir="rtl">

        <nav class="flex flex-col gap-1 text-sm font-medium">

            <a href="{{ url('/') }}"
            class="px-3 py-2.5 rounded-lg transition-all duration-200
                    {{ request()->is('/') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">
                خانه
            </a>

            <a href="{{ url('projects') }}"
            class="px-3 py-2.5 rounded-lg transition-all duration-200
                    {{ request()->is('projects') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">
                پروژه ها
            </a>

            <a href="{{ url('blogs') }}"
            class="px-3 py-2.5 rounded-lg transition-all duration-200
                    {{ request()->is('blogs') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">
                مقالات
            </a>

            <a href="{{ url('concrete') }}"
            class="px-3 py-2.5 rounded-lg transition-all duration-200
                    {{ request()->is('concrete') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">
                بتن
            </a>

            <a href="{{ url('/about') }}"
            class="px-3 py-2.5 rounded-lg transition-all duration-200
                    {{ request()->is('about') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">
                درباره ما
            </a>

            <a href="{{ url('contact') }}"
            class="px-3 py-2.5 rounded-lg transition-all duration-200
                    {{ request()->is('contact') ? 'text-[#1b263b] bg-[#1b263b]/10 font-semibold' : 'text-[#415a77] hover:text-[#1b263b] hover:bg-[#1b263b]/8' }}">
                تماس با ما
            </a>

            <div class="mt-3 pt-3 border-t border-[#778da9]/20">
                <a href="{{ url('client_orders/create') }}"
                class="flex items-center justify-center w-full px-4 py-3
                        bg-[#1b263b] text-[#e0e1dd] font-semibold text-sm rounded-lg
                        hover:bg-[#0d1b2a] active:scale-95 transition-all duration-150">
                    ثبت سفارش
                </a>
            </div>

        </nav>
    </div>

</header>
