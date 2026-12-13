@extends('layouts.app')

@section('title', 'Modul Pembelajaran — BISA')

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
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        <span>Modul &amp; Rangkuman Konsep Terstruktur</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-charcoal-dark dark:text-white leading-[1.08] tracking-tight">
                        Kumpulan Materi
                        <span class="relative inline-block text-bisa">
                            Terstruktur
                            <svg class="w-full h-3 -mt-0.5 text-gold/80" viewBox="0 0 220 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 9C60 3 150 2 217 8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                        Pahami teori inti, konsep dasar, dan rangkuman rumus penting sebelum menaklukkan latihan soal serta simulasi tryout.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <div class="relative">
                            <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" x-model="query" placeholder="Cari judul modul atau subtes..."
                                   class="pl-10 pr-4 py-2.5 rounded-full bg-white dark:bg-[#161922] border border-charcoal/15 dark:border-white/15 text-xs text-charcoal-dark dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20 w-64 sm:w-72 transition shadow-2xs">
                        </div>
                        <a href="{{ route('map.show') }}" class="px-5 py-2.5 bg-charcoal-dark dark:bg-white/10 hover:bg-bisa dark:hover:bg-bisa text-white text-xs font-bold rounded-full transition inline-flex items-center gap-2">
                            <i class="bi bi-map-fill"></i>
                            <span>Buka Peta Belajar</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 hidden lg:flex justify-end animate-slide-right">
                    <div class="sticker-badge bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 rounded-[28px] p-5 flex items-center gap-4 rotate-2 animate-bob-slow">
                        <svg class="w-11 h-11 shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                            <rect x="4" y="6" width="24" height="7" rx="2" fill="#F5921B" />
                            <rect x="8" y="15" width="24" height="7" rx="2" fill="#2B2E38" />
                            <rect x="5" y="24" width="22" height="6" rx="2" fill="#FFB800" />
                        </svg>
                        <div>
                            <div class="text-xs font-black text-charcoal-dark dark:text-white">{{ count($completedModuleIds) }} Modul Tuntas</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Tandai selesai untuk membuka level berikutnya.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 relative z-10 space-y-12 animate-fade-in-up">
        @foreach($categories as $cat)
            <div>
                <div class="flex items-center gap-3 pb-3 mb-6 border-b border-charcoal/10 dark:border-white/10">
                    <span class="px-3 py-1 rounded-full bg-blue-600 text-white text-xs font-black uppercase tracking-wider">
                        {{ $cat->name }}
                    </span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">Kumpulan modul subtes {{ $cat->name }}</span>
                </div>

                <div class="space-y-6">
                    @foreach($cat->subjects as $subj)
                        @if($subj->modules->isNotEmpty())
                            <div class="bg-white dark:bg-[#161922] rounded-[28px] p-6 sm:p-7 border border-charcoal/10 dark:border-white/10 shadow-xs">
                                <h3 class="font-black text-base text-charcoal-dark dark:text-white mb-4 flex items-center gap-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-bisa"></span>
                                    <span>{{ $subj->name }}</span>
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($subj->modules as $mod)
                                        @php $isDone = in_array($mod->id, $completedModuleIds); @endphp
                                        <a href="{{ route('module.show', $mod->id) }}"
                                           x-show="!query || '{{ strtolower($mod->title . ' ' . $subj->name) }}'.includes(query.toLowerCase())"
                                           class="p-4 rounded-2xl border transition-all duration-150 flex items-start gap-3.5 group hover:-translate-y-0.5
                                                {{ $isDone
                                                    ? 'border-emerald-300/60 dark:border-emerald-700/40 bg-emerald-50/50 dark:bg-emerald-950/20 hover:border-emerald-500'
                                                    : 'border-charcoal/10 dark:border-white/10 bg-[#FFFBF5] dark:bg-white/5 hover:border-bisa hover:bg-white dark:hover:bg-white/10' }}
                                           ">
                                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 font-bold text-sm
                                                {{ $isDone ? 'bg-success text-white shadow-xs' : 'bg-blue-100 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300' }}
                                            ">
                                                <i class="bi {{ $isDone ? 'bi-check-lg' : 'bi-book' }}"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-bold text-xs sm:text-sm text-charcoal-dark dark:text-white group-hover:text-bisa transition line-clamp-1 mb-1">
                                                    {{ $mod->title }}
                                                </h4>
                                                <span class="text-[11px] text-slate-400 flex items-center gap-1">
                                                    <i class="bi bi-clock"></i> {{ $mod->reading_time_minutes }} menit baca
                                                </span>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
