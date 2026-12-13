@extends('layouts.app')

@section('title', 'BISA — Belajar Intensif dan Simulasi Akademik | Persiapan Masuk Perguruan Tinggi')

@section('content')

{{-- =========================================================================
     A. HERO SECTION — Asymmetrical Editorial Canvas + Living Mascot Stage
========================================================================= --}}
<section class="relative overflow-hidden bg-[#FFFBF5] dark:bg-[#0B0D13] pt-10 pb-20 lg:pt-16 lg:pb-28 border-b border-amber-200/50 dark:border-white/5 transition-colors duration-200">
    {{-- Subtle warm editorial notebook grid --}}
    <div class="absolute inset-0 opacity-[0.04] dark:opacity-[0.06] pointer-events-none"
         style="background-image: linear-gradient(to right, #2B2E38 1px, transparent 1px), linear-gradient(to bottom, #2B2E38 1px, transparent 1px); background-size: 36px 36px;">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">

            {{-- Left Column (7 cols): Expressive Asymmetrical Typography --}}
            <div class="lg:col-span-7 space-y-7 relative z-10">
                <div class="flex flex-wrap items-center gap-2.5 animate-fade-in-down">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 shadow-2xs text-xs font-extrabold text-charcoal-dark dark:text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-bisa animate-pulse"></span>
                        <span>BiSA — Belajar Intensif &amp; Simulasi Akademik</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-bisa-100/90 dark:bg-bisa/20 text-bisa-800 dark:text-bisa-300 text-[11px] font-bold -rotate-1 border border-bisa/25">
                        <i class="bi bi-mortarboard-fill"></i> Khusus SMA / SMK
                    </span>
                </div>

                <div class="animate-slide-left space-y-4">
                    <h1 class="text-4xl sm:text-5xl lg:text-[58px] font-black text-charcoal-dark dark:text-white leading-[1.06] tracking-tight">
                        <span class="block">Siap Masuk</span>
                        <span class="relative inline-block mt-1 text-bisa">
                            Perguruan Tinggi
                            {{-- Hand-crafted editorial brush underline SVG --}}
                            <svg class="w-full h-3.5 -mt-1 text-gold/80 dark:text-bisa/70" viewBox="0 0 320 14" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 10.5C75 3.5 215 1.5 317 9.5" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="block mt-1">
                            dengan Langkah
                            <span class="inline-block px-3.5 py-0.5 ml-1 rounded-2xl bg-charcoal-dark dark:bg-white text-white dark:text-charcoal-dark text-3xl sm:text-4xl lg:text-[44px] align-middle -rotate-1 shadow-md">
                                Terarah.
                            </span>
                        </span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl pt-2">
                        Bukan sekadar tumpukan soal. Latih pemahamanmu langkah demi langkah lewat modul ringkas, latihan instan, kuis bertimer, hingga tryout berstandar UTBK bersama maskot belajar <strong>BiSA</strong>.
                    </p>
                </div>

                {{-- Primary & Secondary CTAs --}}
                <div class="flex flex-wrap items-center gap-3.5 pt-1 animate-fade-in-up delay-150">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="group inline-flex items-center gap-2.5 px-7 py-4 bg-bisa hover:bg-bisa-dark text-white font-extrabold text-sm rounded-full shadow-lg shadow-bisa/25 hover:shadow-xl hover:shadow-bisa/35 transition-all hover:-translate-y-0.5">
                            <span>Lanjut Belajar Sekarang</span>
                            <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="group inline-flex items-center gap-2.5 px-7 py-4 bg-bisa hover:bg-bisa-dark text-white font-extrabold text-sm rounded-full shadow-lg shadow-bisa/25 hover:shadow-xl hover:shadow-bisa/35 transition-all hover:-translate-y-0.5">
                            <span>Mulai Belajar Gratis</span>
                            <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1"></i>
                        </a>
                    @endauth

                    <a href="#cara-belajar"
                       class="inline-flex items-center gap-2 px-6 py-4 bg-white dark:bg-[#161922] border-2 border-charcoal/10 dark:border-white/15 text-charcoal-dark dark:text-slate-100 font-bold text-sm rounded-full hover:border-bisa hover:text-bisa transition">
                        <i class="bi bi-play-circle-fill text-bisa text-base"></i>
                        <span>Lihat Pengalaman Belajar</span>
                    </a>
                </div>

                {{-- Editorial Quick Highlights (No Boxes) --}}
                <div class="pt-5 border-t border-charcoal/10 dark:border-white/10 flex flex-wrap items-center gap-x-7 gap-y-3 text-xs text-slate-600 dark:text-slate-400 animate-fade-in-up delay-250">
                    <span class="inline-flex items-center gap-2 font-semibold">
                        <i class="bi bi-patch-check-fill text-emerald-500 text-sm"></i> Silabus SNPMB Terkini
                    </span>
                    <span class="inline-flex items-center gap-2 font-semibold">
                        <i class="bi bi-stopwatch-fill text-bisa text-sm"></i> Simulasi Timer Server
                    </span>
                    <span class="inline-flex items-center gap-2 font-semibold">
                        <i class="bi bi-robot text-purple-500 text-sm"></i> Didampingi KakAI 24/7
                    </span>
                </div>
            </div>

            {{-- Right Column (5 cols): Interactive Mascot Stage + Floating Academic Stickers --}}
            <div class="lg:col-span-5 relative animate-slide-right">
                <div class="relative max-w-md mx-auto py-8 sm:py-10">

                    {{-- Organic Warm Editorial Backdrop Blob SVG --}}
                    <svg class="w-full h-auto text-bisa-100/90 dark:text-bisa/10 pointer-events-none select-none" viewBox="0 0 420 420" fill="none" aria-hidden="true">
                        <path d="M359.5 142.8C392.4 203.2 387.8 286.6 339.7 336.4C291.6 386.2 200 402.4 130.6 373.8C61.2 345.2 14 271.8 24.4 200.6C34.8 129.4 102.8 60.4 176.2 42.6C249.6 24.8 326.6 82.4 359.5 142.8Z" fill="currentColor" />
                        <circle cx="210" cy="210" r="176" stroke="#F5921B" stroke-opacity="0.22" stroke-width="2" stroke-dasharray="8 8" />
                    </svg>

                    {{-- Center Living Mascot --}}
                    <div class="absolute inset-0 flex items-center justify-center p-8">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="Maskot Belajar BISA"
                             class="w-64 sm:w-80 max-w-full h-auto object-contain drop-shadow-xl animate-bob-slow select-none">
                    </div>

                    {{-- Sticker 1 (Top Left): Books + Modul --}}
                    <div data-parallax="0.06"
                         class="sticker-badge absolute top-2 left-0 sm:-left-4 bg-white dark:bg-[#1A1E27] border border-charcoal/10 dark:border-white/15 rounded-2xl px-3.5 py-2.5 flex items-center gap-2.5 -rotate-6 animate-sticker delay-150">
                        {{-- Custom Flat SVG Books Icon --}}
                        <svg class="w-8 h-8 shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                            <rect x="4" y="8" width="24" height="7" rx="2" fill="#F5921B" />
                            <rect x="8" y="16" width="24" height="7" rx="2" fill="#2B2E38" />
                            <rect x="5" y="24" width="22" height="6" rx="2" fill="#FFB800" />
                        </svg>
                        <div>
                            <div class="text-xs font-black text-charcoal-dark dark:text-white leading-none">Modul + Latihan</div>
                            <div class="text-[10px] font-semibold text-slate-400 mt-0.5">Belajar tanpa buru-buru</div>
                        </div>
                    </div>

                    {{-- Sticker 2 (Top Right): Graduation Cap --}}
                    <div data-parallax="-0.05"
                         class="sticker-badge absolute top-6 right-0 sm:-right-4 bg-charcoal-dark dark:bg-[#1E222D] text-white border border-white/15 rounded-2xl px-3.5 py-2.5 flex items-center gap-2.5 rotate-6 animate-sticker delay-250">
                        <svg class="w-7 h-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <path d="M16 5L3 11.5L16 18L29 11.5L16 5Z" fill="#FFB800" />
                            <path d="M8 15.5V22C8 24.5 11.5 26.5 16 26.5C20.5 26.5 24 24.5 24 22V15.5L16 19.5L8 15.5Z" fill="#F5921B" />
                            <path d="M27 12.5V21" stroke="#FFF3E6" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <div>
                            <div class="text-xs font-black leading-none">Target PTN</div>
                            <div class="text-[10px] text-amber-300 font-semibold mt-0.5">SNBT · TKA · UTBK</div>
                        </div>
                    </div>

                    {{-- Sticker 3 (Bottom Left): Target & Streak --}}
                    <div data-parallax="0.04"
                         class="sticker-badge absolute bottom-4 left-1 sm:-left-2 bg-white dark:bg-[#1A1E27] border border-charcoal/10 dark:border-white/15 rounded-2xl px-3.5 py-2.5 flex items-center gap-2.5 -rotate-3 animate-sticker delay-350 animate-bob-reverse">
                        <span class="w-8 h-8 rounded-xl bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-300 flex items-center justify-center text-base">
                            <i class="bi bi-bullseye"></i>
                        </span>
                        <div>
                            <div class="text-xs font-black text-charcoal-dark dark:text-white leading-none">Peta Level Bertahap</div>
                            <div class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5">Naik level tiap tuntas</div>
                        </div>
                    </div>

                    {{-- Sticker 4 (Bottom Right): Floating Pencil & Score Badge --}}
                    <div data-parallax="-0.06"
                         class="sticker-badge absolute bottom-2 right-2 sm:-right-2 bg-bisa text-white rounded-2xl px-3.5 py-2.5 flex items-center gap-2 rotate-3 animate-sticker delay-400">
                        <i class="bi bi-stars text-base text-amber-200"></i>
                        <div class="text-xs font-black">Skor IRT Akurat</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     B. LEARNING EXPERIENCE (#cara-belajar) — Interactive Mode Workbench
========================================================================= --}}
<section id="cara-belajar"
         x-data="{
            mode: 'latihan',
            picked: null,
            moduleDone: false
         }"
         class="py-20 lg:py-28 bg-white dark:bg-[#0B0D13] transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12" data-reveal>
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-bisa-50 dark:bg-bisa/15 text-bisa text-xs font-bold uppercase tracking-wider border border-bisa/20 mb-3">
                    <i class="bi bi-controller"></i> Pengalaman Belajar BISA
                </span>
                <h2 class="text-3xl sm:text-4xl font-black text-charcoal-dark dark:text-white tracking-tight">
                    Belajar Sesuai Ritmemu—Dari Santai hingga Simulasi Ketat.
                </h2>
            </div>

            {{-- Editorial Pill Mode Switcher --}}
            <div class="flex flex-wrap items-center gap-2 p-1.5 rounded-full bg-slate-100 dark:bg-[#161922] border border-slate-200/80 dark:border-white/10 self-start lg:self-auto">
                <button type="button" @click="mode = 'latihan'"
                        :class="mode === 'latihan' ? 'bg-bisa text-white shadow-sm font-extrabold' : 'text-slate-600 dark:text-slate-300 font-semibold hover:text-bisa'"
                        class="px-4 py-2 rounded-full text-xs transition">01 · Latihan</button>
                <button type="button" @click="mode = 'kuis'"
                        :class="mode === 'kuis' ? 'bg-bisa text-white shadow-sm font-extrabold' : 'text-slate-600 dark:text-slate-300 font-semibold hover:text-bisa'"
                        class="px-4 py-2 rounded-full text-xs transition">02 · Kuis</button>
                <button type="button" @click="mode = 'tryout'"
                        :class="mode === 'tryout' ? 'bg-bisa text-white shadow-sm font-extrabold' : 'text-slate-600 dark:text-slate-300 font-semibold hover:text-bisa'"
                        class="px-4 py-2 rounded-full text-xs transition">03 · Tryout</button>
                <button type="button" @click="mode = 'modul'"
                        :class="mode === 'modul' ? 'bg-bisa text-white shadow-sm font-extrabold' : 'text-slate-600 dark:text-slate-300 font-semibold hover:text-bisa'"
                        class="px-4 py-2 rounded-full text-xs transition">04 · Modul</button>
            </div>
        </div>

        {{-- Interactive Stage --}}
        <div class="grid lg:grid-cols-12 gap-8 items-center">

            {{-- Left Editorial Description (5 cols) --}}
            <div class="lg:col-span-5 space-y-6" data-reveal="left">
                <div x-show="mode === 'latihan'" x-transition.opacity.duration.150ms class="space-y-4">
                    <span class="text-xs font-black uppercase tracking-widest text-bisa">Mode 01 / Latihan Bebas</span>
                    <h3 class="text-2xl sm:text-3xl font-black text-charcoal-dark dark:text-white leading-tight">
                        Pahami Konsep Tanpa Tekanan Timer.
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Begitu kamu memilih jawaban, sistem langsung memberi tahu apakah jawabanmu tepat atau keliru—lengkap dengan pembahasan per soal yang bisa langsung dibuka.
                    </p>
                    <a href="{{ route('practice.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-charcoal-dark dark:bg-bisa text-white text-xs font-extrabold hover:bg-bisa dark:hover:bg-bisa-dark transition">
                        <span>Coba Latihan Soal</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div x-show="mode === 'kuis'" x-cloak x-transition.opacity.duration.150ms class="space-y-4">
                    <span class="text-xs font-black uppercase tracking-widest text-purple-600 dark:text-purple-400">Mode 02 / Kuis Berwaktu</span>
                    <h3 class="text-2xl sm:text-3xl font-black text-charcoal-dark dark:text-white leading-tight">
                        Latih Ketahanan &amp; Kecepatan Berpikir.
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Durasi dihitung langsung dari server sehingga tidak reset meski halaman dimuat ulang. Selama kuis berjalan, status benar/salah disembunyikan agar fokusmu terjaga penuh.
                    </p>
                    <a href="{{ route('quizzes.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-purple-600 hover:bg-purple-700 text-white text-xs font-extrabold transition">
                        <span>Jelajahi Daftar Kuis</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div x-show="mode === 'tryout'" x-cloak x-transition.opacity.duration.150ms class="space-y-4">
                    <span class="text-xs font-black uppercase tracking-widest text-emerald-600 dark:text-emerald-400">Mode 03 / Tryout Akbar</span>
                    <h3 class="text-2xl sm:text-3xl font-black text-charcoal-dark dark:text-white leading-tight">
                        Ukur Posisimu di Peringkat Nasional.
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Simulasi utuh menyerupai hari H ujian dengan penilaian skala IRT, rekap benar/salah/kosong, serta evaluasi akurasi di tiap kategori subtes.
                    </p>
                    <a href="{{ route('tryouts.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold transition">
                        <span>Lihat Event Tryout</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div x-show="mode === 'modul'" x-cloak x-transition.opacity.duration.150ms class="space-y-4">
                    <span class="text-xs font-black uppercase tracking-widest text-blue-600 dark:text-blue-400">Mode 04 / Modul Terstruktur</span>
                    <h3 class="text-2xl sm:text-3xl font-black text-charcoal-dark dark:text-white leading-tight">
                        Pelajari Materi Inti Sebelum Bertanding.
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Setiap subtes dilengkapi modul bacaan ringkas lengkap dengan estimasi waktu baca dan penanda selesai yang langsung membuka node level berikutnya.
                    </p>
                    <a href="{{ route('modules.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold transition">
                        <span>Baca Modul Belajar</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Right Interactive Specimen Playground (7 cols) --}}
            <div class="lg:col-span-7" data-reveal="right">
                <div class="bg-[#FFFBF5] dark:bg-[#161922] rounded-[32px] p-6 sm:p-8 border border-charcoal/10 dark:border-white/10 shadow-xl min-h-[380px] flex flex-col justify-between">

                    {{-- Specimen 1: LIVE Clickable Latihan Soal --}}
                    <div x-show="mode === 'latihan'" x-transition.opacity.duration.150ms class="space-y-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="px-3 py-1 rounded-full bg-bisa-100 dark:bg-bisa/20 text-bisa-800 dark:text-bisa-300 font-bold">
                                Coba Klik Jawaban di Bawah Ini
                            </span>
                            <span class="text-slate-400 font-semibold">Penalaran Umum</span>
                        </div>
                        <p class="text-sm sm:text-base font-bold text-charcoal-dark dark:text-white leading-relaxed">
                            Jika harga buku naik, maka daya beli siswa menurun. Saat ini daya beli siswa tidak menurun. Kesimpulan yang paling tepat adalah...
                        </p>
                        <div class="space-y-2.5 text-xs sm:text-sm">
                            <button type="button" @click="picked = 'A'"
                                    :class="picked === 'A' ? 'border-rose-500 bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300' : 'border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-charcoal-dark dark:text-slate-200 hover:border-bisa'"
                                    class="w-full text-left p-3.5 rounded-2xl border-2 transition flex items-center justify-between gap-3 font-medium">
                                <span>A. Harga buku pasti mengalami kenaikan</span>
                                <i x-show="picked === 'A'" x-cloak class="bi bi-x-circle-fill text-rose-500"></i>
                            </button>
                            <button type="button" @click="picked = 'B'"
                                    :class="picked === 'B' ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-800 dark:text-emerald-200' : 'border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-charcoal-dark dark:text-slate-200 hover:border-bisa'"
                                    class="w-full text-left p-3.5 rounded-2xl border-2 transition flex items-center justify-between gap-3 font-medium">
                                <span>B. Harga buku tidak naik</span>
                                <i x-show="picked === 'B'" x-cloak class="bi bi-check-circle-fill text-emerald-500"></i>
                            </button>
                        </div>
                        <div x-show="picked" x-cloak x-transition class="p-4 rounded-2xl bg-white dark:bg-[#11141C] border border-bisa/30 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                            <strong class="text-bisa block mb-1"><i class="bi bi-lightbulb-fill mr-1"></i>Pembahasan Instan:</strong>
                            Dengan kaidah <em>Modus Tollens</em> (P → Q dan ~Q), kesimpulan sahnya adalah ~P, yakni <strong>harga buku tidak naik</strong>.
                        </div>
                    </div>

                    {{-- Specimen 2: Kuis Timer Preview --}}
                    <div x-show="mode === 'kuis'" x-cloak x-transition.opacity.duration.150ms class="space-y-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-purple-700 dark:text-purple-300">Simulasi Kuis Kuantitatif</span>
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-purple-600 text-white font-mono text-xs font-black">
                                <i class="bi bi-stopwatch"></i> 24:18
                            </span>
                        </div>
                        <div class="p-4 rounded-2xl bg-white dark:bg-[#1E222D] border border-slate-200/80 dark:border-white/10 text-xs text-slate-600 dark:text-slate-300">
                            <i class="bi bi-shield-lock-fill text-purple-500 mr-1.5"></i>
                            Status benar/salah dan pembahasan terkunci otomatis hingga timer habis atau tombol <strong>Kumpulkan</strong> ditekan.
                        </div>
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Navigasi Status Soal</div>
                            <div class="grid grid-cols-6 gap-2 max-w-sm">
                                @for($q = 1; $q <= 12; $q++)
                                    <div class="h-9 rounded-xl flex items-center justify-center text-xs font-bold {{ $q <= 6 ? 'bg-purple-600 text-white' : ($q === 7 ? 'ring-2 ring-purple-600 bg-white dark:bg-[#1E222D] text-purple-600' : 'bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-400') }}">
                                        {{ $q }}
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    {{-- Specimen 3: Tryout IRT Evaluation --}}
                    <div x-show="mode === 'tryout'" x-cloak x-transition.opacity.duration.150ms class="space-y-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-emerald-700 dark:text-emerald-300">Rapor Tryout Nasional #04</span>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 text-[11px] font-extrabold">Lolos Passing Grade</span>
                        </div>
                        <div class="grid grid-cols-3 gap-3 text-center">
                            <div class="p-4 rounded-2xl bg-white dark:bg-[#1E222D] border border-slate-200/70 dark:border-white/10">
                                <div class="text-[11px] text-slate-400">Skor IRT</div>
                                <div class="text-2xl font-black text-bisa">695</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-white dark:bg-[#1E222D] border border-slate-200/70 dark:border-white/10">
                                <div class="text-[11px] text-slate-400">Akurasi</div>
                                <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400">85%</div>
                            </div>
                            <div class="p-4 rounded-2xl bg-white dark:bg-[#1E222D] border border-slate-200/70 dark:border-white/10">
                                <div class="text-[11px] text-slate-400">Rank</div>
                                <div class="text-2xl font-black text-charcoal-dark dark:text-white">#18</div>
                            </div>
                        </div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            Dilengkapi analisis kekuatan subtes agar kamu tahu bab mana yang paling mendongkrak skor akhir.
                        </div>
                    </div>

                    {{-- Specimen 4: Modul Reader Toggle --}}
                    <div x-show="mode === 'modul'" x-cloak x-transition.opacity.duration.150ms class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 text-xs font-bold">Modul 01 · Penalaran Deduktif</span>
                            <span class="text-xs text-slate-400"><i class="bi bi-clock mr-1"></i> 6 menit baca</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-white dark:bg-[#1E222D] border border-slate-200/70 dark:border-white/10 text-xs text-slate-600 dark:text-slate-300 leading-relaxed space-y-2">
                            <p><strong class="text-charcoal-dark dark:text-white">Intisari Bab:</strong> Kenali perbedaan pernyataan kuantor universal (<em>semua</em>) dan partikular (<em>sebagian/ada</em>) sebelum menarik kesimpulan.</p>
                            <p class="text-[11px] text-slate-400">Tersedia contoh soal terapan + catatan ringkas siap ulang.</p>
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-xs text-slate-500 dark:text-slate-400" x-text="moduleDone ? 'Tersimpan selesai (+50 XP)' : 'Klik untuk simulasi selesai:'"></span>
                            <button type="button" @click="moduleDone = !moduleDone"
                                    :class="moduleDone ? 'bg-success text-white' : 'bg-blue-600 hover:bg-blue-700 text-white'"
                                    class="px-4 py-2 rounded-full text-xs font-bold transition flex items-center gap-1.5">
                                <i class="bi" :class="moduleDone ? 'bi-check-circle-fill' : 'bi-bookmark-check'"></i>
                                <span x-text="moduleDone ? 'Modul Selesai' : 'Tandai Selesai'"></span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     C. LEARNING CATEGORIES (#programs) — Distinctive Track Bands (TKA, SNBT, UTBK)
========================================================================= --}}
<section id="programs" class="py-20 lg:py-24 bg-[#FFFBF5] dark:bg-[#10131D] border-y border-amber-200/50 dark:border-white/5 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <div class="max-w-2xl mb-10" data-reveal>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white dark:bg-white/5 text-bisa text-xs font-bold uppercase tracking-wider border border-bisa/20 mb-3">
                <i class="bi bi-compass-fill"></i> Tiga Jalur Utama
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-charcoal-dark dark:text-white tracking-tight">
                Setiap Seleksi Punya Strategi Berbeda.
            </h2>
        </div>

        {{-- Band 1: SNBT (Editorial Dark Accent Band) --}}
        <div class="bg-charcoal-dark dark:bg-[#161922] text-white rounded-[32px] p-7 sm:p-10 border border-white/10 grid lg:grid-cols-12 gap-8 items-center" data-reveal="left">
            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full bg-bisa text-white text-xs font-black uppercase">SNBT</span>
                    <span class="text-xs font-semibold text-amber-300">Seleksi Nasional Berdasarkan Tes</span>
                </div>
                <h3 class="text-2xl sm:text-3xl font-black tracking-tight">7 Subtes TPS &amp; Literasi Terintegrasi</h3>
                <p class="text-sm text-slate-300 leading-relaxed max-w-xl">
                    Bangun logika penalaran umum, ketangkasan kuantitatif, dan ketajaman literasi dua bahasa dalam satu perjalanan level terstruktur.
                </p>
                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach(['Penalaran Umum', 'Pengetahuan Kuantitatif', 'PBM', 'PPU', 'Lit. Indonesia', 'Lit. Inggris', 'Penalaran Matematika'] as $sub)
                        <span class="px-3 py-1 rounded-full bg-white/10 text-slate-200 text-[11px] font-semibold">{{ $sub }}</span>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between gap-4">
                <div class="text-left lg:text-right">
                    <div class="text-3xl font-black text-bisa">7 Subtes</div>
                    <div class="text-xs text-slate-400">Lengkap dengan Peta Level &amp; Tryout IRT</div>
                </div>
                <a href="{{ route('map.show', ['categorySlug' => 'snbt']) }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-bisa hover:bg-bisa-dark text-white text-xs font-extrabold transition shadow-lg shadow-bisa/25">
                    <span>Masuk Jalur SNBT</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        {{-- Band 2 & 3: TKA + UTBK Asymmetric Duo (NOT identical boxes) --}}
        <div class="grid lg:grid-cols-12 gap-6">
            {{-- TKA (7 cols) --}}
            <div class="lg:col-span-7 bg-white dark:bg-[#161922] rounded-[32px] p-7 sm:p-8 border border-charcoal/10 dark:border-white/10 flex flex-col justify-between" data-reveal="left">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-5">
                    <div class="space-y-3">
                        <div class="flex items-center gap-2.5">
                            <span class="px-3 py-1 rounded-full bg-amber-100 dark:bg-bisa/20 text-bisa-800 dark:text-bisa-300 text-xs font-black uppercase">TKA</span>
                            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Tes Kemampuan Akademik</span>
                        </div>
                        <h3 class="text-2xl font-black text-charcoal-dark dark:text-white">Pendalaman Saintek, Soshum &amp; Soal Kompleks</h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            Mendukung tipe soal pilihan tunggal maupun pilihan ganda kompleks (multi-jawaban), lengkap dengan stimulus gambar, grafik, serta arsip soal ujian mandiri.
                        </p>
                    </div>
                    {{-- Geometric Atom/Formula SVG Emblem --}}
                    <svg class="w-16 h-16 shrink-0 text-bisa hidden sm:block" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <ellipse cx="32" cy="32" rx="26" ry="10" transform="rotate(30 32 32)" stroke="currentColor" stroke-width="2.5" />
                        <ellipse cx="32" cy="32" rx="26" ry="10" transform="rotate(-30 32 32)" stroke="#FFB800" stroke-width="2.5" />
                        <circle cx="32" cy="32" r="5" fill="currentColor" />
                    </svg>
                </div>
                <div class="mt-6 pt-5 border-t border-slate-100 dark:border-white/10 flex items-center justify-between">
                    <span class="text-xs text-slate-400">Matematika · Fisika · Kimia · Ekonomi · dll.</span>
                    <a href="{{ route('map.show', ['categorySlug' => 'tka']) }}" class="text-xs font-extrabold text-bisa hover:underline inline-flex items-center gap-1.5">
                        <span>Jelajahi TKA</span> <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- UTBK (5 cols) --}}
            <div class="lg:col-span-5 bg-blue-50/70 dark:bg-[#131926] rounded-[32px] p-7 sm:p-8 border border-blue-200/70 dark:border-blue-800/30 flex flex-col justify-between" data-reveal="right">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-blue-600 text-white text-xs font-black uppercase">UTBK</span>
                        <i class="bi bi-laptop text-xl text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <h3 class="text-2xl font-black text-charcoal-dark dark:text-white">Simulasi CAT &amp; Strategi Waktu</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        Latih pengambilan keputusan cepat di bawah tekanan waktu server nyata agar tidak kehabisan waktu di hari ujian.
                    </p>
                </div>
                <div class="mt-6 pt-5 border-t border-blue-200/60 dark:border-white/10 flex items-center justify-between">
                    <span class="text-xs font-semibold text-blue-700 dark:text-blue-300">Auto-submit &amp; Review</span>
                    <a href="{{ route('map.show', ['categorySlug' => 'utbk']) }}" class="text-xs font-extrabold text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center gap-1.5">
                        <span>Jelajahi UTBK</span> <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     D. HOW BISA WORKS — Connected Animated Learning Journey Timeline
========================================================================= --}}
<section class="py-20 lg:py-28 bg-white dark:bg-[#0B0D13] transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-bisa-50 dark:bg-bisa/15 text-bisa text-xs font-bold uppercase tracking-wider border border-bisa/20 mb-3">
                <i class="bi bi-signpost-2-fill"></i> Alur Perjalanan Belajar
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-charcoal-dark dark:text-white tracking-tight">
                Dari Titik Mulai Menuju Kampus Impian
            </h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-3 leading-relaxed">
                Setiap tahapan saling terhubung: materi membuka pemahaman, latihan mengasah ketelitian, dan simulasi menguji kesiapanmu.
            </p>
        </div>

        <div class="relative">
            {{-- Animated SVG Dashed Connector Path (Desktop) --}}
            <svg class="hidden lg:block absolute top-11 left-[10%] w-[80%] h-8 pointer-events-none" viewBox="0 0 900 32" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <path d="M 10 16 Q 150 2, 300 16 T 600 16 T 890 16"
                      stroke="#F5921B" stroke-opacity="0.45" stroke-width="3" stroke-dasharray="10 8" class="animate-dash-flow" />
            </svg>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 relative z-10">
                @php
                    $journeySteps = [
                        ['num' => '01', 'icon' => 'bi-flag-fill', 'bg' => 'bg-bisa text-white', 'title' => 'Tentukan Target PTN', 'desc' => 'Pilih jalur SNBT, TKA, atau UTBK serta jurusan tujuan agar peta belajar langsung terarah.'],
                        ['num' => '02', 'icon' => 'bi-book-half', 'bg' => 'bg-blue-600 text-white', 'title' => 'Kuasai Modul & Latihan', 'desc' => 'Pelajari materi inti lalu kerjakan soal tanpa timer dengan pembahasan instan per nomor.'],
                        ['num' => '03', 'icon' => 'bi-stopwatch-fill', 'bg' => 'bg-purple-600 text-white', 'title' => 'Taklukkan Kuis & Tryout', 'desc' => 'Uji kecepatan dan akurasi dalam simulasi berwaktu untuk membuka milestone berikutnya.'],
                        ['num' => '04', 'icon' => 'bi-trophy-fill', 'bg' => 'bg-emerald-600 text-white', 'title' => 'Evaluasi & Raih PTN', 'desc' => 'Pantau subtes terkuat maupun yang perlu diperkuat lewat grafik progres real-time.'],
                    ];
                @endphp

                @foreach($journeySteps as $idx => $step)
                    <div class="flex flex-col items-start lg:items-center lg:text-center group" data-reveal style="transition-delay: {{ $idx * 90 }}ms;">
                        <div class="relative mb-5">
                            <div class="w-16 h-16 rounded-2xl {{ $step['bg'] }} flex items-center justify-center text-2xl shadow-lg group-hover:-translate-y-1.5 group-hover:scale-105 transition-all duration-300">
                                <i class="bi {{ $step['icon'] }}"></i>
                            </div>
                            <span class="absolute -top-2 -right-2 px-2 py-0.5 rounded-full bg-white dark:bg-[#161922] border border-slate-200 dark:border-white/15 text-[10px] font-black text-charcoal-dark dark:text-white shadow-2xs">
                                {{ $step['num'] }}
                            </span>
                        </div>
                        <h3 class="text-base font-extrabold text-charcoal-dark dark:text-white mb-2">{{ $step['title'] }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     E. LEARNING PROGRESS & F. KakAI TUTOR — Split Visual Storytelling
========================================================================= --}}
<section class="py-20 lg:py-24 bg-[#FFFBF5] dark:bg-[#10131D] border-t border-amber-200/50 dark:border-white/5 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

        {{-- Part E: Learning Progress --}}
        <div class="grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6" data-reveal="left">
                <div class="bg-white dark:bg-[#161922] rounded-[32px] p-7 sm:p-8 border border-charcoal/10 dark:border-white/10 shadow-lg space-y-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-bisa">Pelacak Progres Nyata</span>
                            <h3 class="text-xl font-black text-charcoal-dark dark:text-white">Kemajuan Belajar Terpantau</h3>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-bisa-50 dark:bg-bisa/15 border border-bisa/25 flex flex-col items-center justify-center">
                            <span class="text-lg font-black text-bisa leading-none">76%</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase mt-0.5">Siap</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1.5">
                                <span class="text-charcoal-dark dark:text-slate-200">TKA Mandiri</span>
                                <span class="text-bisa">82%</span>
                            </div>
                            <div class="h-2.5 rounded-full bg-slate-100 dark:bg-white/10 overflow-hidden">
                                <div data-progress-bar="82%" class="h-full bg-bisa rounded-full transition-all duration-1000 ease-out" style="width: 0%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1.5">
                                <span class="text-charcoal-dark dark:text-slate-200">SNBT Terpadu</span>
                                <span class="text-amber-500">74%</span>
                            </div>
                            <div class="h-2.5 rounded-full bg-slate-100 dark:bg-white/10 overflow-hidden">
                                <div data-progress-bar="74%" class="h-full bg-gold rounded-full transition-all duration-1000 ease-out" style="width: 0%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1.5">
                                <span class="text-charcoal-dark dark:text-slate-200">UTBK CAT</span>
                                <span class="text-blue-500">61%</span>
                            </div>
                            <div class="h-2.5 rounded-full bg-slate-100 dark:bg-white/10 overflow-hidden">
                                <div data-progress-bar="61%" class="h-full bg-info rounded-full transition-all duration-1000 ease-out" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 dark:border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="text-emerald-600 dark:text-emerald-400 font-bold"><i class="bi bi-award-fill mr-1"></i>Kuat: Penalaran Umum</span>
                        <span class="text-amber-600 dark:text-amber-400 font-bold"><i class="bi bi-lightning-fill mr-1"></i>Fokus: Kuantitatif</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5" data-reveal="right">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white dark:bg-white/5 text-bisa text-xs font-bold uppercase tracking-wider border border-bisa/20">
                    <i class="bi bi-graph-up-arrow"></i> Progress &amp; Evaluasi
                </span>
                <h2 class="text-3xl sm:text-4xl font-black text-charcoal-dark dark:text-white tracking-tight leading-tight">
                    Tahu Persis Apa yang Sudah Dikuasai &amp; Perlu Ditingkatkan.
                </h2>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Setiap modul yang selesai, latihan yang dikerjakan, dan hasil kuis langsung tercatat otomatis. Kamu bisa melihat riwayat nilai, tingkat akurasi, hingga subtes yang paling butuh latihan tambahan.
                </p>
                <div class="pt-2">
                    <a href="{{ route('snbp.index') }}" class="inline-flex items-center gap-2 text-xs font-extrabold text-bisa hover:underline">
                        <i class="bi bi-calculator-fill"></i>
                        <span>Cek juga fitur Rasionalisasi Nilai Rapor SNBP →</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Part F: KakAI Character-Based Interactive Showcase --}}
        <div x-data="{
                activePrompt: 0,
                prompts: [
                    { q: 'KakAI, gimana trik cepat soal silogisme?', a: 'Tandai kata kuantor seperti \"semua\" vs \"sebagian\", lalu gambar irisan himpunan sederhana. Jika premis menyebut \"tidak semua\", artinya ada anggota yang tidak memenuhi syarat.' },
                    { q: 'Kenapa jawabanku salah di soal logika ini?', a: 'Kesalahan umum terjadi saat menganggap implikasi (P → Q) sama dengan konversnya (Q → P). Yang pasti benar adalah kontraposisinya (~Q → ~P).' },
                    { q: 'Subtes mana yang sebaiknya kulatih dulu?', a: 'Mulai dari Penalaran Umum untuk membangun pola pikir, lanjut ke Pengetahuan Kuantitatif 15 soal/hari, lalu uji ketahanan lewat mode Kuis berwaktu!' }
                ]
             }"
             class="bg-white dark:bg-[#161922] rounded-[32px] p-7 sm:p-10 border border-charcoal/10 dark:border-white/10 shadow-xl grid lg:grid-cols-12 gap-8 items-center"
             data-reveal>
            <div class="lg:col-span-5 space-y-4">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Maskot KakAI BISA"
                         class="w-14 h-14 rounded-2xl bg-bisa-50 dark:bg-white/10 p-1.5 border border-bisa/25 animate-bob-reverse">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full bg-purple-100 dark:bg-purple-950/50 text-purple-700 dark:text-purple-300 text-[10px] font-black uppercase">Tutor AI 24/7</span>
                        <h3 class="text-2xl font-black text-charcoal-dark dark:text-white mt-0.5">Kenalan dengan KakAI</h3>
                    </div>
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Masih bingung setelah membaca pembahasan? Tanya langsung ke <strong>KakAI</strong> untuk membedah konsep dasar, analogi, dan langkah cepat pengerjaan soal.
                </p>
                <a href="{{ route('kakai.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-bisa hover:bg-bisa-dark text-white text-xs font-extrabold transition shadow-md shadow-bisa/20">
                    <i class="bi bi-robot"></i>
                    <span>Tanya KakAI Sekarang</span>
                </a>
            </div>

            <div class="lg:col-span-7 space-y-4">
                <div class="flex flex-wrap gap-2">
                    <template x-for="(item, idx) in prompts" :key="idx">
                        <button type="button" @click="activePrompt = idx"
                                :class="activePrompt === idx ? 'bg-charcoal-dark dark:bg-bisa text-white border-transparent' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-white/10 hover:border-bisa'"
                                class="px-3.5 py-2 rounded-full border text-xs font-bold transition" x-text="item.q"></button>
                    </template>
                </div>

                <div class="p-5 rounded-2xl bg-[#FFFBF5] dark:bg-[#11141C] border border-bisa/25 space-y-3">
                    <div class="flex items-center gap-2 text-xs font-extrabold text-bisa">
                        <i class="bi bi-chat-dots-fill"></i>
                        <span>Jawaban KakAI:</span>
                    </div>
                    <p class="text-sm text-charcoal-dark dark:text-slate-200 leading-relaxed" x-text="prompts[activePrompt].a"></p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     G. TESTIMONIALS (#testimoni) & TENTANG (#tentang) — Editorial Voices
========================================================================= --}}
<section id="testimoni" class="py-20 bg-white dark:bg-[#0B0D13] transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-4" data-reveal="left">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-bisa-50 dark:bg-bisa/15 text-bisa text-xs font-bold uppercase tracking-wider border border-bisa/20">
                    <i class="bi bi-chat-quote-fill"></i> Cerita Siswa
                </span>
                <h2 class="text-3xl font-black text-charcoal-dark dark:text-white tracking-tight">
                    Dirancang agar Konsisten Dipakai Belajar Setiap Hari.
                </h2>
                <p id="tentang" class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    <strong>BISA (Belajar Intensif dan Simulasi Akademik)</strong> memadukan ketelitian akademik dengan perjalanan level yang jelas—mendukung mode terang &amp; gelap serta nyaman diakses dari laptop maupun ponsel.
                </p>
            </div>

            <div class="lg:col-span-7 space-y-4" data-reveal="right">
                <blockquote class="p-6 rounded-3xl bg-[#FFFBF5] dark:bg-[#161922] border border-charcoal/10 dark:border-white/10">
                    <p class="text-sm sm:text-base font-medium text-charcoal-dark dark:text-slate-200 leading-relaxed">
                        "Biasanya bingung mau mulai belajar dari bab mana, sekarang tinggal ikuti checkpoint di map. Latihannya santai dan pembahasannya langsung muncul."
                    </p>
                    <footer class="mt-3 text-xs font-bold text-bisa">— Nadia Putri, Siswa Kelas XII · Target SNBT</footer>
                </blockquote>

                <div class="grid sm:grid-cols-2 gap-4">
                    <blockquote class="p-5 rounded-3xl bg-slate-50 dark:bg-[#161922] border border-slate-200/70 dark:border-white/10">
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            "Mode kuis dengan timer server melatih saya supaya tidak panik melihat waktu berjalan."
                        </p>
                        <footer class="mt-3 text-xs font-bold text-charcoal-dark dark:text-white">— Rafi Pratama, SMK</footer>
                    </blockquote>
                    <blockquote class="p-5 rounded-3xl bg-slate-50 dark:bg-[#161922] border border-slate-200/70 dark:border-white/10">
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            "Grafik progres memudahkan saya tahu subtes mana yang nilainya masih harus dikejar."
                        </p>
                        <footer class="mt-3 text-xs font-bold text-charcoal-dark dark:text-white">— Alya Rahmawati, Alumni SNBT</footer>
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     H. FINAL CALL TO ACTION — Memorable Mascot Closing Stage
========================================================================= --}}
<section class="py-16 lg:py-24 bg-[#FFFBF5] dark:bg-[#0B0D13] transition-colors duration-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
        <div class="bg-charcoal-dark dark:bg-[#161922] rounded-[36px] p-8 sm:p-12 lg:p-14 text-white border border-white/10 shadow-2xl grid lg:grid-cols-12 gap-8 items-center relative overflow-hidden">
            <div class="lg:col-span-8 space-y-5 relative z-10">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-bisa/20 text-bisa-300 border border-bisa/30 text-xs font-extrabold uppercase tracking-wider">
                    <i class="bi bi-rocket-takeoff-fill"></i> Mulai Perjalananmu Hari Ini
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-black leading-tight tracking-tight">
                    Sudah Siap Melangkah Menuju Perguruan Tinggi Impian?
                </h2>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl">
                    Daftar akun gratis, pilih jalur belajarmu, dan mulai taklukkan level pertama bersama <strong>BiSA</strong>.
                </p>
                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2.5 px-8 py-4 bg-bisa hover:bg-bisa-dark text-white font-extrabold text-sm rounded-full shadow-xl shadow-bisa/30 transition hover:-translate-y-0.5">
                            <span>Buka Dashboard Belajar</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2.5 px-8 py-4 bg-bisa hover:bg-bisa-dark text-white font-extrabold text-sm rounded-full shadow-xl shadow-bisa/30 transition hover:-translate-y-0.5">
                            <span>Daftar Gratis Sekarang</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-7 py-4 bg-white/10 hover:bg-white/15 border border-white/15 text-white font-bold text-sm rounded-full transition">
                            <span>Sudah Punya Akun</span>
                        </a>
                    @endauth
                </div>
            </div>

            <div class="lg:col-span-4 flex items-center justify-center relative z-10">
                <div class="relative">
                    <img src="{{ asset('images/logo.png') }}" alt="Maskot BISA"
                         class="w-48 sm:w-56 h-auto object-contain animate-bob-slow drop-shadow-2xl">
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const revealElements = document.querySelectorAll('[data-reveal]');
        const progressBars = document.querySelectorAll('[data-progress-bar]');

        if (!prefersReduced && 'IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -36px 0px' });

            revealElements.forEach(el => revealObserver.observe(el));

            const barObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.style.width = entry.target.dataset.progressBar;
                        barObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            progressBars.forEach(bar => barObserver.observe(bar));
        } else {
            revealElements.forEach(el => el.classList.add('revealed'));
            progressBars.forEach(bar => {
                bar.style.width = bar.dataset.progressBar;
            });
        }

        // Subtle lightweight parallax for hero academic stickers
        if (!prefersReduced) {
            const parallaxEls = document.querySelectorAll('[data-parallax]');
            let ticking = false;
            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(() => {
                        const y = window.scrollY;
                        parallaxEls.forEach(el => {
                            const speed = parseFloat(el.dataset.parallax) || 0;
                            el.style.translate = `0px ${Math.min(40, y * speed)}px`;
                        });
                        ticking = false;
                    });
                    ticking = true;
                }
            }, { passive: true });
        }
    });
</script>
@endpush
