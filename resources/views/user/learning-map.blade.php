@extends('layouts.app')

@section('title', 'Peta Belajar — ' . ($currentSubject ? $currentSubject->name : 'BISA'))

@section('content')
<div class="relative overflow-hidden bg-[#FFFBF5] dark:bg-[#0B0D13] min-h-screen pb-24 transition-colors duration-200">
    {{-- Editorial Notebook Grid Background --}}
    <div class="absolute inset-0 opacity-[0.035] dark:opacity-[0.05] pointer-events-none"
         style="background-image: linear-gradient(to right, #2B2E38 1px, transparent 1px), linear-gradient(to bottom, #2B2E38 1px, transparent 1px); background-size: 36px 36px;">
    </div>

    {{-- Sticky Category & Subject Pill Ribbon (Aligned Below Floating Pill Navbar) --}}
    <div class="bg-[#FFFBF5]/90 dark:bg-[#0B0D13]/90 backdrop-blur-xl border-b border-amber-200/60 dark:border-white/10 sticky top-20 z-30 transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex items-center justify-between gap-4 pb-2.5 mb-2.5 border-b border-charcoal/10 dark:border-white/10">
                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
                    @foreach($categories as $cat)
                        <a href="{{ route('map.show', ['categorySlug' => $cat->slug]) }}"
                           class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-extrabold transition flex items-center gap-2 shrink-0 {{ $currentCategory->id === $cat->id ? 'bg-bisa text-white shadow-md shadow-bisa/25' : 'bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/10 text-charcoal-dark dark:text-slate-300 hover:border-bisa hover:text-bisa' }}">
                            <span>{{ $cat->name }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/10 shadow-2xs text-xs shrink-0">
                    <i class="bi bi-compass-fill text-bisa"></i>
                    <span class="font-bold text-charcoal-dark dark:text-white">{{ $currentSubject ? $currentSubject->name : 'Pilih Subtes' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
                @foreach($subjects as $subj)
                    <a href="{{ route('map.show', ['categorySlug' => $currentCategory->slug, 'subjectSlug' => $subj->slug]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-bold transition shrink-0 {{ $currentSubject && $currentSubject->id === $subj->id ? 'bg-charcoal-dark dark:bg-bisa text-white shadow-xs' : 'bg-white/80 dark:bg-white/5 text-slate-600 dark:text-slate-300 border border-charcoal/10 dark:border-white/10 hover:border-bisa hover:text-bisa' }}">
                        {{ $subj->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Asymmetrical Editorial Header Section --}}
    <section class="relative pt-10 pb-8 border-b border-amber-200/50 dark:border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4 animate-slide-left">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 shadow-2xs text-xs font-extrabold text-charcoal-dark dark:text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-bisa animate-pulse"></span>
                        <span>Learning Adventure Map • {{ $currentCategory->name }}</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-charcoal-dark dark:text-white leading-[1.08] tracking-tight">
                        {{ $currentSubject ? $currentSubject->name : 'Peta Perjalanan Belajar' }}
                        <svg class="w-44 h-3 mt-1 text-bisa/80" viewBox="0 0 200 12" fill="none" aria-hidden="true">
                            <path d="M2 9C55 3 135 2 198 8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                        </svg>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl">
                        {{ $currentSubject ? $currentSubject->description : 'Selesaikan tantangan setiap level secara bertahap untuk membuka materi berikutnya hingga siap menghadapi simulasi ujian.' }}
                    </p>

                    {{-- Legend Pills --}}
                    <div class="flex flex-wrap items-center gap-3 pt-2 text-xs font-bold">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/10 text-emerald-600 dark:text-emerald-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-success"></span> Selesai
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-bisa-50 dark:bg-bisa/20 border border-bisa/30 text-bisa">
                            <span class="w-2.5 h-2.5 rounded-full bg-bisa animate-ping"></span> Tantangan Aktif
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/10 text-blue-600 dark:text-blue-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-info"></span> Tersedia
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/70 dark:bg-white/5 border border-charcoal/10 dark:border-white/10 text-slate-400">
                            <i class="bi bi-lock-fill"></i> Terkunci
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-4 hidden lg:flex justify-end animate-slide-right">
                    <div class="relative">
                        <div class="sticker-badge bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 rounded-[28px] p-5 flex items-center gap-4 rotate-2 animate-bob-slow">
                            <img src="{{ asset('images/logo.png') }}" alt="Maskot BISA" class="w-20 h-20 object-contain shrink-0">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-bisa block">Misi Aktif</span>
                                <div class="text-sm font-black text-charcoal-dark dark:text-white">{{ $levels->count() }} Level Terarah</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Kumpulkan XP &amp; kuasai materi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- The Learning Map Journey Canvas --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 relative z-10 animate-fade-in-up">
        @if($levels->isEmpty())
            <div class="bg-white dark:bg-[#161922] rounded-[32px] p-12 text-center border border-charcoal/10 dark:border-white/10 shadow-sm">
                <div class="w-16 h-16 rounded-2xl bg-bisa-50 dark:bg-bisa/15 text-bisa flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="bi bi-map"></i>
                </div>
                <h3 class="text-lg font-black text-charcoal-dark dark:text-white">Belum Ada Level Tersedia</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Admin sedang menyiapkan peta belajar untuk mata pelajaran ini.</p>
            </div>
        @else
            <div class="relative py-6">
                {{-- Winding Connector Track --}}
                <div class="absolute left-1/2 top-12 bottom-12 w-2 -translate-x-1/2 bg-gradient-to-b from-bisa via-gold to-slate-200 dark:to-white/10 rounded-full z-0 hidden sm:block"></div>
                <div class="absolute left-8 top-12 bottom-12 w-1.5 bg-gradient-to-b from-bisa via-gold to-slate-200 dark:to-white/10 rounded-full z-0 sm:hidden"></div>

                <div class="space-y-14 relative z-10">
                    {{-- START CHECKPOINT --}}
                    <div class="flex items-center sm:justify-center pl-2 sm:pl-0">
                        <div class="sticker-badge bg-white dark:bg-[#161922] px-5 py-2.5 rounded-full border-2 border-bisa flex items-center gap-2">
                            <i class="bi bi-flag-fill text-bisa"></i>
                            <span class="text-xs font-black text-charcoal-dark dark:text-white uppercase tracking-widest">Titik Mulai</span>
                        </div>
                    </div>

                    @foreach($levels as $index => $level)
                        @php
                            $state = $nodeStates[$level->id] ?? 'locked';
                            $isRight = $index % 2 === 1;
                        @endphp

                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-8 {{ $isRight ? 'sm:flex-row-reverse' : '' }}">
                            {{-- Left/Right Level Card --}}
                            <div class="w-full sm:w-1/2 pl-16 sm:pl-0 {{ $isRight ? 'sm:text-left' : 'sm:text-right' }}">
                                <div class="bg-white dark:bg-[#161922] rounded-[28px] p-5 sm:p-6 border transition-all duration-300
                                    {{ $state === 'current' ? 'border-2 border-bisa shadow-xl shadow-bisa/15 ring-4 ring-bisa/10 dark:ring-bisa/20' : '' }}
                                    {{ $state === 'completed' ? 'border-emerald-300/70 dark:border-emerald-800/40 bg-emerald-50/40 dark:bg-emerald-950/20' : '' }}
                                    {{ $state === 'available' ? 'border-charcoal/10 dark:border-white/10 hover:border-bisa shadow-sm' : '' }}
                                    {{ $state === 'locked' ? 'border-slate-200/80 dark:border-white/5 bg-white/60 dark:bg-white/[0.03] opacity-75' : '' }}
                                ">
                                    <div class="flex items-center gap-2 {{ $isRight ? 'justify-start' : 'sm:justify-end' }} mb-2.5">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider
                                            {{ $level->type === 'material' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' : '' }}
                                            {{ $level->type === 'practice' ? 'bg-bisa-100 dark:bg-bisa/20 text-bisa-800 dark:text-bisa-300' : '' }}
                                            {{ $level->type === 'quiz' ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300' : '' }}
                                            {{ $level->type === 'tryout' ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300' : '' }}
                                        ">
                                            {{ ucfirst($level->type) }}
                                        </span>
                                        <span class="text-xs font-extrabold text-amber-600 dark:text-amber-400">
                                            +{{ $level->xp_reward }} XP
                                        </span>
                                    </div>

                                    <h3 class="font-black text-base text-charcoal-dark dark:text-white mb-1">
                                        Level {{ $level->level_number }}: {{ $level->title }}
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-4">
                                        {{ $level->description }}
                                    </p>

                                    @if($state === 'locked')
                                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-100 dark:bg-white/5 text-slate-400 dark:text-slate-500 text-xs font-bold">
                                            <i class="bi bi-lock-fill"></i>
                                            <span>Selesaikan level sebelumnya</span>
                                        </div>
                                    @elseif($level->type === 'material')
                                        @php $module = $level->modules->first(); @endphp
                                        <a href="{{ $module ? route('module.show', $module->id) : '#' }}"
                                           class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-extrabold text-white bg-blue-600 hover:bg-blue-700 transition shadow-sm">
                                            <span>Baca Modul</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @elseif($level->type === 'practice')
                                        <a href="{{ route('practice.start', ['subjectId' => $currentSubject->id, 'levelId' => $level->id]) }}"
                                           class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-extrabold text-white bg-bisa hover:bg-bisa-dark transition shadow-md shadow-bisa/20">
                                            <span>Mulai Latihan</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @elseif($level->type === 'quiz')
                                        @php $quiz = $level->quizzes->first(); @endphp
                                        <a href="{{ $quiz ? route('quiz.show', $quiz->id) : '#' }}"
                                           class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-extrabold text-white bg-purple-600 hover:bg-purple-700 transition shadow-md shadow-purple-600/20">
                                            <span>Mulai Kuis (Timer)</span>
                                            <i class="bi bi-stopwatch"></i>
                                        </a>
                                    @elseif($level->type === 'tryout')
                                        @php $tryout = $level->quizzes->first(); @endphp
                                        <a href="{{ $tryout ? route('quiz.show', $tryout->id) : route('tryouts.index') }}"
                                           class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-extrabold text-white bg-emerald-600 hover:bg-emerald-700 transition shadow-md shadow-emerald-600/20">
                                            <span>Simulasi Tryout</span>
                                            <i class="bi bi-lightning-charge-fill"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            {{-- Center Node Icon --}}
                            <div class="absolute left-8 sm:left-1/2 -translate-x-1/2 flex items-center justify-center">
                                @if($state === 'completed')
                                    <div class="w-14 h-14 rounded-full bg-success text-white flex items-center justify-center shadow-lg shadow-success/30 ring-4 ring-[#FFFBF5] dark:ring-[#0B0D13]">
                                        <i class="bi bi-check-lg text-2xl"></i>
                                    </div>
                                @elseif($state === 'current')
                                    <div class="w-16 h-16 rounded-full bg-bisa text-white flex items-center justify-center shadow-xl shadow-bisa/40 ring-4 ring-bisa/25 animate-pulse-glow border-2 border-white dark:border-[#0B0D13]">
                                        <i class="bi bi-star-fill text-2xl"></i>
                                    </div>
                                @elseif($state === 'available')
                                    <div class="w-14 h-14 rounded-full bg-info text-white flex items-center justify-center shadow-md ring-4 ring-[#FFFBF5] dark:ring-[#0B0D13]">
                                        <i class="bi bi-play-fill text-2xl"></i>
                                    </div>
                                @else
                                    <div class="w-12 h-12 rounded-full bg-slate-200 dark:bg-white/10 text-slate-400 dark:text-slate-500 flex items-center justify-center ring-4 ring-[#FFFBF5] dark:ring-[#0B0D13]">
                                        <i class="bi bi-lock-fill text-base"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="hidden sm:block sm:w-1/2"></div>
                        </div>
                    @endforeach

                    {{-- FINAL TROPHY --}}
                    <div class="flex items-center sm:justify-center pl-2 sm:pl-0 pt-4">
                        <div class="sticker-badge bg-charcoal-dark dark:bg-bisa text-white px-6 py-3 rounded-full flex items-center gap-2.5">
                            <i class="bi bi-trophy-fill text-gold text-lg"></i>
                            <span class="text-xs font-black uppercase tracking-wider">Perguruan Tinggi Impian Menanti!</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
