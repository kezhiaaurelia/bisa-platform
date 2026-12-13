@extends('layouts.app')

@section('title', 'Pilih Mata Pelajaran — Mode Latihan BISA')

@section('content')
<div x-data="{ query: '' }" class="relative overflow-hidden bg-[#FFFBF5] dark:bg-[#0B0D13] min-h-screen pb-24 transition-colors duration-200">
    {{-- Editorial Notebook Grid Background --}}
    <div class="absolute inset-0 opacity-[0.035] dark:opacity-[0.05] pointer-events-none"
         style="background-image: linear-gradient(to right, #2B2E38 1px, transparent 1px), linear-gradient(to bottom, #2B2E38 1px, transparent 1px); background-size: 36px 36px;">
    </div>

    {{-- Asymmetrical Editorial Header --}}
    <section class="relative pt-10 pb-10 border-b border-amber-200/50 dark:border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4 animate-slide-left">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 shadow-2xs text-xs font-extrabold text-charcoal-dark dark:text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-bisa animate-pulse"></span>
                        <span>Mode Latihan Bebas • Tanpa Batas Waktu</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-charcoal-dark dark:text-white leading-[1.08] tracking-tight">
                        Pilih Subtes &amp;
                        <span class="relative inline-block text-bisa">
                            Mulai Latihan
                            <svg class="w-full h-3 -mt-0.5 text-gold/80" viewBox="0 0 240 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 9C65 3 165 2 237 8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                        Kerjakan soal secara santai tanpa tekanan timer, cek kebenaran jawaban seketika, dan pahami konsep lewat pembahasan lengkap per nomor.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <div class="relative">
                            <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" x-model="query" placeholder="Cari subtes / mata pelajaran..."
                                   class="pl-10 pr-4 py-2.5 rounded-full bg-white dark:bg-[#161922] border border-charcoal/15 dark:border-white/15 text-xs text-charcoal-dark dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20 w-64 sm:w-72 transition shadow-2xs">
                        </div>
                        <a href="{{ route('map.show') }}" class="px-5 py-2.5 bg-charcoal-dark dark:bg-white/10 hover:bg-bisa dark:hover:bg-bisa text-white text-xs font-bold rounded-full transition inline-flex items-center gap-2">
                            <i class="bi bi-map-fill"></i>
                            <span>Buka Peta Belajar</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 hidden lg:flex justify-end animate-slide-right">
                    <div class="sticker-badge bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 rounded-[28px] p-5 flex items-center gap-4 -rotate-2 animate-bob-slow">
                        <span class="w-12 h-12 rounded-2xl bg-bisa text-white flex items-center justify-center text-xl shadow-md shadow-bisa/25 shrink-0">
                            <i class="bi bi-lightbulb-fill"></i>
                        </span>
                        <div>
                            <div class="text-xs font-black text-charcoal-dark dark:text-white">Feedback Instan</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Pembahasan langsung terbuka &amp; terhubung ke KakAI.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories & Subjects Grid --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 relative z-10 space-y-12 animate-fade-in-up">
        @forelse($categories as $cat)
            <div>
                <div class="flex items-center justify-between gap-4 pb-3 mb-5 border-b border-charcoal/10 dark:border-white/10">
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-charcoal-dark dark:bg-bisa text-white text-xs font-black uppercase tracking-wider">
                            {{ $cat->name }}
                        </span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 hidden sm:inline">{{ $cat->description }}</span>
                    </div>
                    <a href="{{ route('map.show', ['categorySlug' => $cat->slug]) }}" class="text-xs font-extrabold text-bisa hover:underline inline-flex items-center gap-1 shrink-0">
                        <span>Lihat Peta {{ $cat->name }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($cat->subjects as $subj)
                        <div x-show="!query || '{{ strtolower($subj->name . ' ' . $cat->name) }}'.includes(query.toLowerCase())"
                             class="bg-white dark:bg-[#161922] rounded-[28px] p-6 border border-charcoal/10 dark:border-white/10 hover:border-bisa dark:hover:border-bisa shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 group flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-bisa-50 dark:bg-bisa/15 text-bisa">
                                        {{ $cat->name }}
                                    </span>
                                    <i class="bi bi-journal-check text-slate-300 dark:text-slate-600 group-hover:text-bisa transition"></i>
                                </div>
                                <h3 class="font-black text-charcoal-dark dark:text-white group-hover:text-bisa transition mb-2 text-lg leading-snug">
                                    {{ $subj->name }}
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 mb-5 leading-relaxed">
                                    {{ $subj->description }}
                                </p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between">
                                <a href="{{ route('map.show', ['categorySlug' => $cat->slug, 'subjectSlug' => $subj->slug]) }}"
                                   class="text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-bisa transition inline-flex items-center gap-1">
                                    <i class="bi bi-signpost-split"></i> Map
                                </a>
                                <a href="{{ route('practice.start', $subj->id) }}"
                                   class="px-4 py-2 bg-bisa hover:bg-bisa-dark text-white rounded-full text-xs font-extrabold transition shadow-sm shadow-bisa/20 inline-flex items-center gap-1.5">
                                    <span>Mulai Latihan</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-[#161922] rounded-[32px] p-12 text-center border border-charcoal/10 dark:border-white/10 shadow-xs">
                <div class="w-14 h-14 rounded-2xl bg-bisa-50 dark:bg-bisa/15 text-bisa flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="bi bi-journals"></i>
                </div>
                <h3 class="text-lg font-black text-charcoal-dark dark:text-white">Belum Ada Mata Pelajaran</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Admin sedang menyiapkan daftar mata pelajaran untuk latihan.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
