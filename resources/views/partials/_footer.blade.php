<footer dir="rtl">

    {{-- ===== MAIN FOOTER with background image overlay ===== --}}
    {{--
        BACKGROUND IMAGE DESCRIPTION FOR AI GENERATION:
        -----------------------------------------------
        A wide-format dark architectural photograph, shot from a low angle looking upward
        at a large modern concrete and steel structure — a bridge underpass or industrial
        building skeleton. The scene is dusk/twilight. The concrete surfaces are raw,
        textured, with natural weathering. Steel beams cross diagonally in the upper portion.
        The sky between the beams shows deep navy-to-midnight gradient.

        COLOR PALETTE: Strictly matching #0d1b2a (near black), #1b263b (dark navy),
        #415a77 (steel blue-grey), #778da9 (muted blue), #e0e1dd (pale off-white highlights).
        No warm tones. No orange or amber. Only cool steely blues and dark neutrals.

        MOOD: Industrial, serious, professional, solid. Like a company that builds things
        that last. No people. No sky visible except between structure gaps.

        ASPECT RATIO: 16:9 or wider. Landscape orientation.
        STYLE: Photorealistic. Slightly desaturated. High contrast between light concrete
        edges and deep shadow masses.

        Save as: /img/footer-bg.jpg
        Recommended size: 1920x800px
    --}}

    <div class="relative bg-[#1b263b]">

        {{-- BG image (replace src once image is generated) --}}
        <img src="/img/footer-bg.jpg"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover opacity-50 select-none pointer-events-none">

        {{-- Dark overlay gradient for readability (lighter so image shows through) --}}
        <div class="absolute inset-0 bg-gradient-to-b from-[#1b263b]/40 via-[#1b263b]/55 to-[#0d1b2a]/85 pointer-events-none"></div>

        {{-- Content --}}
        <div class="relative z-10 max-w-7xl mx-auto px-6 py-14">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

                {{-- COL 1 — Company Info --}}
                <div class="space-y-6">

                    {{-- Light logo on dark bg ✓ --}}
                    <img src="/img/icon/prss-light.png"
                         alt="پیشرو راه صنعت ساحل"
                         class="h-12 w-auto object-contain">

                    <p class="text-[#778da9] text-sm leading-7">
                        شیراز، بلوار ستارخان<br>
                        مجتمع تجاری شیراز مال، واحد ۶۱۵
                    </p>

                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#415a77]/30 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-[#778da9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            {{-- Dark bg → light text ✓ --}}
                            <a href="tel:07136470048" class="text-[#778da9] hover:text-[#e0e1dd] transition-colors" dir="ltr">07136470048 - 9</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#415a77]/30 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-[#778da9]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <a href="mailto:peshrorss@yahoo.com" class="text-[#778da9] hover:text-[#e0e1dd] transition-colors">peshrorss@yahoo.com</a>
                        </li>
                    </ul>

                    {{-- Social icons --}}
                    <div class="flex gap-2.5">
                        <a href="#" aria-label="Email"
                           class="w-9 h-9 rounded-lg bg-[#415a77]/30 hover:bg-[#415a77] text-[#778da9] hover:text-[#e0e1dd] flex items-center justify-center transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </a>
                        <a href="#" aria-label="Facebook"
                           class="w-9 h-9 rounded-lg bg-[#415a77]/30 hover:bg-[#415a77] text-[#778da9] hover:text-[#e0e1dd] flex items-center justify-center transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                            </svg>
                        </a>
                        <a href="#" aria-label="Instagram"
                           class="w-9 h-9 rounded-lg bg-[#415a77]/30 hover:bg-[#415a77] text-[#778da9] hover:text-[#e0e1dd] flex items-center justify-center transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                            </svg>
                        </a>
                        <a href="#" aria-label="WhatsApp"
                           class="w-9 h-9 rounded-lg bg-[#415a77]/30 hover:bg-[#415a77] text-[#778da9] hover:text-[#e0e1dd] flex items-center justify-center transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zM12 0C5.373 0 0 5.373 0 12c0 2.117.554 4.107 1.523 5.832L.057 23.535a.75.75 0 00.937.917l5.938-1.557A11.944 11.944 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.718 9.718 0 01-4.964-1.362l-.356-.212-3.686.967.983-3.595-.232-.369A9.718 9.718 0 012.25 12C2.25 6.615 6.615 2.25 12 2.25S21.75 6.615 21.75 12 17.385 21.75 12 21.75z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- COL 2 — Useful Links --}}
                <div>
                    <h4 class="text-[#415a77] text-xs font-semibold uppercase tracking-[0.2em] mb-6">لینک های مفید</h4>
                    <ul class="space-y-3">
                        @foreach ([
                            ['href' => '/',                  'label' => 'خانه'],
                            ['href' => 'products',           'label' => 'محصولات'],
                            ['href' => 'recruitment/create', 'label' => 'استخدام'],
                            ['href' => '/about',             'label' => 'درباره ما'],
                            ['href' => 'projects',           'label' => 'پروژه ها'],
                        ] as $link)
                        <li>
                            <a href="{{ url($link['href']) }}"
                               class="flex items-center gap-2.5 text-sm text-[#778da9] hover:text-[#e0e1dd] transition-colors group">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#415a77] group-hover:bg-[#e0e1dd] transition-colors shrink-0"></span>
                                {{ $link['label'] }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- COL 3 — Featured Products --}}
                <div>
                    <h4 class="text-[#415a77] text-xs font-semibold uppercase tracking-[0.2em] mb-6">محصولات منتخب</h4>
                    <ul class="space-y-3">
                        @foreach ([
                            ['href' => '/category/64', 'label' => 'ژل میکرو سیلیس'],
                            ['href' => '/category/60', 'label' => 'ملات تعمیری'],
                            ['href' => '/category/65', 'label' => 'روان کننده'],
                            ['href' => '/products/10', 'label' => 'عایق پلیمر سیمانی'],
                            ['href' => 'category/73',  'label' => 'گروت'],
                        ] as $link)
                        <li>
                            <a href="{{ url($link['href']) }}"
                               class="flex items-center gap-2.5 text-sm text-[#778da9] hover:text-[#e0e1dd] transition-colors group">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#415a77] group-hover:bg-[#e0e1dd] transition-colors shrink-0"></span>
                                {{ $link['label'] }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </div>

    {{-- ===== COPYRIGHT BAR ===== --}}
    <div class="bg-[#0d1b2a] text-[#415a77] text-xs">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <p>
                &copy; {{ date('Y') }} — تمامی حقوق برای شرکت
                <strong class="text-[#778da9] font-semibold">پیشرو راه صنعت ساحل</strong>
                محفوظ می باشد
            </p>
            <a href="https://lordicon.com/" class="hover:text-[#e0e1dd] transition-colors">Icons by Lordicon.com</a>
        </div>
    </div>

</footer>
