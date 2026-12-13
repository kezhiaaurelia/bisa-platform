@extends('layouts.app')

@section('title', 'Dashboard Siswa — BISA')

@section('content')
@php
    $hour = (int) now()->format('H');
    $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));

    $totalFeatured = $featuredLevels->count();
    $completedFeatured = 0;
    $nextLevel = null;

    foreach ($featuredLevels as $lvlCheck) {
        $st = $lvlCheck->getUserStatus($user);
        if ($st === 'completed') {
            $completedFeatured++;
        } elseif ($st === 'available' && !$nextLevel) {
            $nextLevel = $lvlCheck;
        }
    }

    $journeyPercent = $totalFeatured > 0 ? round(($completedFeatured / $totalFeatured) * 100) : 0;
    $totalAssessments = $totalQuizzes + $totalTryouts;
    $firstCatId = $categories->first()?->id ?? 0;

    // SVG circular progress gauge math (r=38 -> circumference ~ 238.76)
    $radius = 38;
    $circumference = 2 * pi() * $radius;
    $dashOffset = $circumference - ($journeyPercent / 100) * $circumference;
@endphp

<div class="relative overflow-hidden bg-[#FFFBF5] dark:bg-[#0B0D13] min-h-screen py-8 pb-20 transition-colors duration-200">
    {{-- Editorial Notebook Grid Background --}}
    <div class="absolute inset-0 opacity-[0.035] dark:opacity-[0.05] pointer-events-none"
         style="background-image: linear-gradient(to right, #2B2E38 1px, transparent 1px), linear-gradient(to bottom, #2B2E38 1px, transparent 1px); background-size: 36px 36px;">
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 relative z-10">

        {{-- 1. Personalized Welcome & Integrated Overview Hero --}}
        <section class="bg-white dark:bg-[#161922] rounded-3xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden animate-fade-in-down">
            <div class="p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-start sm:items-center gap-4 sm:gap-5 min-w-0">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-bisa to-gold text-white font-black text-2xl flex items-center justify-center shadow-lg shadow-bisa/20 ring-4 ring-bisa/10 shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-xs font-bold text-bisa uppercase tracking-wider">{{ $greeting }}</span>
                            @if($user->isPremium())
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-black bg-amber-100 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-gold/30">
                                    <i class="bi bi-star-fill text-[10px]"></i> VIP Premium
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-bisa-50 dark:bg-bisa/15 text-bisa-700 dark:text-bisa-300 border border-bisa/20">
                                    Pejuang {{ strtoupper($user->target_path ?? 'SNBT') }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/30">
                                <i class="bi bi-fire text-amber-500"></i> Aktif Belajar
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-black text-charcoal-dark dark:text-white tracking-tight truncate">
                            Halo, {{ $user->name }}!
                        </h1>

                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                            @if($totalQuestionsAnswered > 0)
                                <span>Terus jaga ritmemu menuju <strong class="text-charcoal-dark dark:text-white">{{ $user->target_major ?? 'Jurusan Impian' }}</strong> — <strong class="text-bisa">{{ $user->target_ptn ?? 'PTN Favorit' }}</strong>.</span>
                            @else
                                <span>Mulai langkah pertamamu menuju <strong class="text-charcoal-dark dark:text-white">{{ $user->target_major ?? 'Jurusan Impian' }}</strong> di <strong class="text-bisa">{{ $user->target_ptn ?? 'PTN Impian' }}</strong>.</span>
                            @endif
                            <a href="{{ route('onboarding') }}" class="inline-flex items-center gap-1 text-xs font-bold text-bisa hover:underline">
                                <i class="bi bi-pencil"></i> Ubah Target
                            </a>
                        </p>
                    </div>
                </div>

                {{-- Primary Quick Actions + Subtle Mascot Visual --}}
                <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 shrink-0">
                    <a href="{{ route('kakai.index') }}"
                       class="px-4 py-2.5 bg-slate-100 dark:bg-white/10 hover:bg-purple-50 dark:hover:bg-purple-950/40 text-charcoal-dark dark:text-white hover:text-purple-700 dark:hover:text-purple-300 border border-slate-200/80 dark:border-white/10 rounded-full text-xs font-bold transition flex items-center gap-2">
                        <i class="bi bi-robot text-purple-600 dark:text-purple-400"></i>
                        <span>Tanya KakAI</span>
                    </a>
                    <a href="{{ route('map.show', ['categorySlug' => strtolower($user->target_path ?? 'snbt')]) }}"
                       class="px-5 py-2.5 bg-bisa hover:bg-bisa-dark text-white text-xs font-extrabold rounded-full shadow-lg shadow-bisa/25 hover:-translate-y-0.5 transition flex items-center gap-2">
                        <i class="bi bi-compass-fill"></i>
                        <span>Buka Peta Belajar</span>
                    </a>
                </div>
            </div>

            {{-- Unified Learning Overview Strip (4 clean metrics without card fatigue) --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-slate-100 dark:divide-white/10 border-t border-slate-100 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.02]">
                <div class="p-4 sm:px-6 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-bisa-100/80 dark:bg-bisa/15 text-bisa flex items-center justify-center text-base shrink-0">
                        <i class="bi bi-pencil-fill"></i>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Soal Dikerjakan</div>
                        <div class="text-xl font-black text-charcoal-dark dark:text-white leading-tight">{{ $totalQuestionsAnswered }}</div>
                    </div>
                </div>

                <div class="p-4 sm:px-6 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-blue-100/80 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center text-base shrink-0">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Latihan Selesai</div>
                        <div class="text-xl font-black text-charcoal-dark dark:text-white leading-tight">{{ $totalPractices }}</div>
                    </div>
                </div>

                <div class="p-4 sm:px-6 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-purple-100/80 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 flex items-center justify-center text-base shrink-0">
                        <i class="bi bi-stopwatch-fill"></i>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Kuis & Tryout</div>
                        <div class="text-xl font-black text-charcoal-dark dark:text-white leading-tight">{{ $totalAssessments }}</div>
                    </div>
                </div>

                <div class="p-4 sm:px-6 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-100/80 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-base shrink-0">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">Rata-Rata Nilai</div>
                        <div class="text-xl font-black text-charcoal-dark dark:text-white leading-tight">{{ number_format($avgScore, 1) }}</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Main Asymmetric Grid (8 + 4 cols) --}}
        <div class="grid lg:grid-cols-12 gap-6 items-start animate-fade-in-up">

            {{-- LEFT COLUMN (8 cols): Progress Visualization + Journey + Subject Shortcuts --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- A. Learning Progress Visualization & Active Journey Map --}}
                <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 sm:p-7 border border-slate-200/80 dark:border-white/10 shadow-xs transition-colors duration-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 pb-6 border-b border-slate-100 dark:border-white/10">
                        <div class="flex items-center gap-4">
                            {{-- Circular Progress Ring --}}
                            <div class="relative w-20 h-20 shrink-0 flex items-center justify-center">
                                <svg class="w-20 h-20 -rotate-90" viewBox="0 0 90 90">
                                    <circle cx="45" cy="45" r="{{ $radius }}" stroke="currentColor" stroke-width="7" fill="transparent"
                                            class="text-slate-100 dark:text-white/10" />
                                    <circle cx="45" cy="45" r="{{ $radius }}" stroke="currentColor" stroke-width="7" fill="transparent"
                                            stroke-linecap="round"
                                            stroke-dasharray="{{ $circumference }}"
                                            stroke-dashoffset="{{ $dashOffset }}"
                                            class="text-bisa transition-all duration-700 ease-out" />
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-base font-black text-charcoal-dark dark:text-white leading-none">{{ $journeyPercent }}%</span>
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 mt-0.5">Progres</span>
                                </div>
                            </div>

                            <div>
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-bisa uppercase tracking-wider">
                                    <i class="bi bi-signpost-split-fill"></i> Perjalanan Belajar Aktif
                                </span>
                                <h2 class="text-lg sm:text-xl font-extrabold text-charcoal-dark dark:text-white mt-0.5">
                                    {{ $featuredSubject ? $featuredSubject->name : 'Peta Belajar SNBT' }}
                                </h2>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    @if($totalFeatured > 0)
                                        {{ $completedFeatured }} dari {{ $totalFeatured }} level selesai •
                                        <span class="font-semibold text-charcoal-dark dark:text-slate-200">
                                            {{ $completedFeatured === $totalFeatured ? 'Subtes tuntas, siap simulasi!' : 'Selesaikan level aktif untuk membuka tahap berikutnya.' }}
                                        </span>
                                    @else
                                        Pilih kategori & subtes untuk mulai menaklukkan level belajar.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0 self-start sm:self-center">
                            <a href="{{ route('progress.index') }}"
                               class="px-3.5 py-2 rounded-full bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/15 text-xs font-bold text-slate-700 dark:text-slate-200 transition">
                                Statistik Detail
                            </a>
                            <a href="{{ route('map.show', ['categorySlug' => 'snbt']) }}"
                               class="px-3.5 py-2 rounded-full bg-bisa-50 dark:bg-bisa/15 hover:bg-bisa hover:text-white text-xs font-bold text-bisa transition inline-flex items-center gap-1">
                                <span>Peta Penuh</span>
                                <i class="bi bi-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Horizontal Interactive Level Stepper --}}
                    @if($featuredLevels->isNotEmpty())
                        <div class="relative pt-7 pb-2">
                            <div class="absolute left-8 right-8 top-[54px] h-1.5 bg-slate-100 dark:bg-white/10 rounded-full z-0 hidden sm:block">
                                <div class="h-full bg-gradient-to-r from-emerald-500 via-bisa to-gold rounded-full transition-all duration-700"
                                     style="width: {{ max(8, $journeyPercent) }}%"></div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-5 gap-4 relative z-10">
                                @foreach($featuredLevels->take(5) as $lvl)
                                    @php $nodeStatus = $lvl->getUserStatus($user); @endphp
                                    <div class="flex sm:flex-col items-center sm:text-center gap-3.5 sm:gap-0 p-3 sm:p-0 rounded-2xl bg-slate-50/70 dark:bg-white/[0.03] sm:bg-transparent sm:dark:bg-transparent border border-slate-100 dark:border-white/5 sm:border-0 group">
                                        {{-- Node Circle --}}
                                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-sm shadow-sm transition-all duration-200 group-hover:-translate-y-0.5 sm:mb-3 shrink-0
                                            {{ $nodeStatus === 'completed' ? 'bg-success text-white shadow-success/20 ring-4 ring-emerald-100 dark:ring-emerald-950/50' : '' }}
                                            {{ $nodeStatus === 'available' ? 'bg-bisa text-white shadow-bisa/30 ring-4 ring-bisa/20 animate-pulse-glow' : '' }}
                                            {{ $nodeStatus === 'locked' ? 'bg-slate-100 dark:bg-white/10 text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-white/10' : '' }}
                                        ">
                                            @if($nodeStatus === 'completed')
                                                <i class="bi bi-check-lg text-lg"></i>
                                            @elseif($nodeStatus === 'available')
                                                <i class="bi bi-star-fill text-base"></i>
                                            @else
                                                <i class="bi bi-lock-fill text-sm"></i>
                                            @endif
                                        </div>

                                        <div class="flex-1 sm:flex-none min-w-0 text-left sm:text-center">
                                            <div class="text-xs font-extrabold text-charcoal-dark dark:text-slate-100 line-clamp-1">
                                                Level {{ $lvl->level_number }}
                                            </div>
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">
                                                {{ $lvl->title }}
                                            </div>
                                        </div>

                                        <div class="sm:mt-2 shrink-0">
                                            @if($nodeStatus === 'available')
                                                <a href="{{ route('practice.start', ['subjectId' => $featuredSubject->id, 'levelId' => $lvl->id]) }}"
                                                   class="inline-flex items-center gap-1 px-3.5 py-1 bg-bisa hover:bg-bisa-dark text-white rounded-full text-[11px] font-bold shadow-xs transition">
                                                    <span>Mulai</span>
                                                    <i class="bi bi-play-fill"></i>
                                                </a>
                                            @elseif($nodeStatus === 'completed')
                                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-success">
                                                    <i class="bi bi-check-circle-fill"></i> Selesai
                                                </span>
                                            @else
                                                <span class="text-[11px] font-medium text-slate-400 dark:text-slate-500">Terkunci</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- B. Subject Shortcuts (Interactive Category Tab Switcher - Zero Bloat) --}}
                <div x-data="{ activeCat: {{ $firstCatId }} }"
                     class="bg-white dark:bg-[#161922] rounded-3xl p-6 sm:p-7 border border-slate-200/80 dark:border-white/10 shadow-xs transition-colors duration-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                        <div>
                            <h3 class="text-base font-extrabold text-charcoal-dark dark:text-white flex items-center gap-2">
                                <i class="bi bi-grid-fill text-bisa text-sm"></i>
                                <span>Pintasan Mata Pelajaran & Subtes</span>
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Pilih kategori persiapan lalu langsung mulai latihan atau buka peta belajarnya.</p>
                        </div>

                        {{-- Category Pill Tabs --}}
                        <div class="flex items-center gap-1.5 p-1 rounded-full bg-slate-100 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 overflow-x-auto no-scrollbar shrink-0">
                            @foreach($categories as $cat)
                                <button type="button"
                                        @click="activeCat = {{ $cat->id }}"
                                        :class="activeCat === {{ $cat->id }} ? 'bg-white dark:bg-bisa text-charcoal-dark dark:text-white shadow-xs font-extrabold' : 'text-slate-600 dark:text-slate-300 font-semibold hover:text-bisa'"
                                        class="px-3.5 py-1.5 rounded-full text-xs transition shrink-0">
                                    {{ $cat->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @foreach($categories as $cat)
                        <div x-show="activeCat === {{ $cat->id }}" x-transition.opacity.duration.150ms>
                            @if($cat->subjects->isEmpty())
                                <div class="p-8 rounded-2xl bg-slate-50 dark:bg-white/5 text-center text-xs text-slate-400">
                                    Belum ada subtes aktif pada kategori {{ $cat->name }}.
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($cat->subjects as $subj)
                                        <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-slate-50/80 dark:bg-white/[0.03] border border-slate-200/70 dark:border-white/10 hover:border-bisa/60 dark:hover:border-bisa/60 transition group">
                                            <div class="min-w-0">
                                                <a href="{{ route('map.show', ['categorySlug' => $cat->slug, 'subjectSlug' => $subj->slug]) }}"
                                                   class="font-bold text-sm text-charcoal-dark dark:text-white group-hover:text-bisa transition block truncate">
                                                    {{ $subj->name }}
                                                </a>
                                                <span class="text-[11px] text-slate-400 line-clamp-1">
                                                    {{ $subj->description ?: 'Materi, latihan, & simulasi terarah' }}
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <a href="{{ route('map.show', ['categorySlug' => $cat->slug, 'subjectSlug' => $subj->slug]) }}"
                                                   title="Buka Peta Belajar"
                                                   class="w-8 h-8 rounded-full bg-white dark:bg-white/10 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 hover:border-bisa hover:text-bisa flex items-center justify-center transition text-xs">
                                                    <i class="bi bi-map"></i>
                                                </a>
                                                <a href="{{ route('practice.start', $subj->id) }}"
                                                   title="Mulai Latihan Langsung"
                                                   class="px-3 py-1.5 rounded-full bg-bisa-50 dark:bg-bisa/15 hover:bg-bisa text-bisa hover:text-white text-[11px] font-bold transition">
                                                    Latih
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-white/10 flex items-center justify-between text-xs">
                                <span class="text-slate-400">{{ $cat->subjects->count() }} subtes tersedia di {{ $cat->name }}</span>
                                <a href="{{ route('map.show', ['categorySlug' => $cat->slug]) }}" class="font-bold text-bisa hover:underline inline-flex items-center gap-1">
                                    <span>Eksplorasi Peta {{ $cat->name }}</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

            {{-- RIGHT COLUMN (4 cols): Next Activities, Recent History, & Motivation --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- A. Upcoming & Recommended Activities --}}
                <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 border border-slate-200/80 dark:border-white/10 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-extrabold text-charcoal-dark dark:text-white flex items-center gap-2">
                            <i class="bi bi-calendar2-check-fill text-bisa"></i>
                            <span>Agenda & Aktivitas Belajar</span>
                        </h3>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-bisa-50 dark:bg-bisa/15 text-bisa">Rekomendasi</span>
                    </div>

                    <div class="space-y-2.5">
                        @if($nextLevel && $featuredSubject)
                            <a href="{{ route('practice.start', ['subjectId' => $featuredSubject->id, 'levelId' => $nextLevel->id]) }}"
                               class="flex items-center gap-3 p-3 rounded-2xl bg-bisa-50/70 dark:bg-bisa/10 border border-bisa/25 hover:border-bisa transition group">
                                <div class="w-9 h-9 rounded-xl bg-bisa text-white flex items-center justify-center text-sm shrink-0">
                                    <i class="bi bi-play-fill"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-extrabold text-charcoal-dark dark:text-white truncate group-hover:text-bisa transition">
                                        Lanjutkan Level {{ $nextLevel->level_number }}: {{ $nextLevel->title }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ $featuredSubject->name }} • +{{ $nextLevel->xp_reward }} XP</div>
                                </div>
                                <i class="bi bi-chevron-right text-xs text-bisa"></i>
                            </a>
                        @endif

                        <a href="{{ route('tryouts.index') }}"
                           class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50/80 dark:bg-white/[0.03] border border-slate-200/70 dark:border-white/10 hover:border-emerald-500/60 transition group">
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-sm shrink-0">
                                <i class="bi bi-trophy-fill"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-charcoal-dark dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition">Event Tryout Nasional</div>
                                <div class="text-[11px] text-slate-400 truncate">Simulasi UTBK dengan skor IRT & ranking</div>
                            </div>
                            <i class="bi bi-chevron-right text-xs text-slate-400"></i>
                        </a>

                        <a href="{{ route('quizzes.index') }}"
                           class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50/80 dark:bg-white/[0.03] border border-slate-200/70 dark:border-white/10 hover:border-purple-500/60 transition group">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 flex items-center justify-center text-sm shrink-0">
                                <i class="bi bi-stopwatch-fill"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-charcoal-dark dark:text-white group-hover:text-purple-600 dark:group-hover:text-purple-400 transition">Kuis Cepat Berwaktu</div>
                                <div class="text-[11px] text-slate-400 truncate">Latih manajemen waktu ujian</div>
                            </div>
                            <i class="bi bi-chevron-right text-xs text-slate-400"></i>
                        </a>

                        <a href="{{ route('live-classes.index') }}"
                           class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50/80 dark:bg-white/[0.03] border border-slate-200/70 dark:border-white/10 hover:border-blue-500/60 transition group">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center text-sm shrink-0">
                                <i class="bi bi-camera-video-fill"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-charcoal-dark dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">Kelas Live Interaktif</div>
                                <div class="text-[11px] text-slate-400 truncate">Belajar bareng tentor & tanya jawab</div>
                            </div>
                            <i class="bi bi-chevron-right text-xs text-slate-400"></i>
                        </a>
                    </div>

                    {{-- Quick Utility Strip (Modul, SNBP, Latihan Bebas) --}}
                    <div class="grid grid-cols-3 gap-2 mt-4 pt-4 border-t border-slate-100 dark:border-white/10 text-center">
                        <a href="{{ route('modules.index') }}" class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-white/5 transition">
                            <i class="bi bi-book-half text-blue-600 dark:text-blue-400 text-sm block mb-0.5"></i>
                            <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300">Modul</span>
                        </a>
                        <a href="{{ route('practice.index') }}" class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-white/5 transition">
                            <i class="bi bi-pencil-square text-bisa text-sm block mb-0.5"></i>
                            <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300">Latihan</span>
                        </a>
                        <a href="{{ route('snbp.index') }}" class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-white/5 transition">
                            <i class="bi bi-graph-up-arrow text-teal-600 dark:text-teal-400 text-sm block mb-0.5"></i>
                            <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300">SNBP</span>
                        </a>
                    </div>
                </div>

                {{-- B. Recent Learning History --}}
                <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 border border-slate-200/80 dark:border-white/10 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-extrabold text-charcoal-dark dark:text-white flex items-center gap-2">
                            <i class="bi bi-clock-history text-bisa"></i>
                            <span>Riwayat Belajar Terakhir</span>
                        </h3>
                        <a href="{{ route('progress.index') }}" class="text-[11px] font-bold text-bisa hover:underline">Lihat Semua</a>
                    </div>

                    @if($recentAttempts->isEmpty())
                        <div class="text-center py-6 px-4 rounded-2xl bg-slate-50 dark:bg-white/[0.03] border border-dashed border-slate-200 dark:border-white/10">
                            <i class="bi bi-journal-plus text-2xl text-slate-300 dark:text-slate-600 block mb-2"></i>
                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Belum ada sesi belajar tercatat.</p>
                            <p class="text-[11px] text-slate-400 mt-1 mb-3">Mulai 1 sesi latihan santai untuk membuka statistik akurasimu.</p>
                            <a href="{{ route('practice.index') }}" class="inline-flex items-center gap-1 px-4 py-1.5 rounded-full bg-bisa text-white text-[11px] font-bold hover:bg-bisa-dark transition">
                                <span>Mulai Latihan</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    @else
                        <div class="space-y-2.5">
                            @foreach($recentAttempts as $attempt)
                                <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50/80 dark:bg-white/[0.03] border border-slate-100 dark:border-white/5 text-xs">
                                    <div class="min-w-0">
                                        <div class="font-bold text-charcoal-dark dark:text-white truncate">
                                            {{ $attempt->quiz ? $attempt->quiz->title : ($attempt->subject ? $attempt->subject->name : 'Latihan Mandiri') }}
                                        </div>
                                        <div class="text-[11px] text-slate-400 flex items-center gap-1.5 mt-0.5">
                                            <span class="uppercase font-bold text-[10px] text-slate-500 dark:text-slate-300">{{ $attempt->type }}</span>
                                            <span>•</span>
                                            <span>{{ $attempt->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="px-2.5 py-1 rounded-full font-black text-xs {{ $attempt->score >= 70 ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400' : 'bg-bisa-50 dark:bg-bisa/15 text-bisa' }}">
                                            {{ number_format($attempt->score, 0) }}
                                        </span>
                                        @if($attempt->status === 'completed')
                                            <a href="{{ route('results.show', $attempt->id) }}" title="Lihat Pembahasan"
                                               class="w-7 h-7 rounded-full bg-white dark:bg-white/10 border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-300 hover:text-bisa hover:border-bisa flex items-center justify-center transition">
                                                <i class="bi bi-arrow-up-right text-[11px]"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- C. Motivational Card & Ambassador Program --}}
                <div class="bg-gradient-to-br from-charcoal to-charcoal-dark dark:from-[#1A1E27] dark:to-[#12141A] rounded-3xl p-5 text-white border border-white/10 shadow-sm relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-bisa/20 text-bisa-300 text-[10px] font-bold uppercase tracking-wider mb-2.5">
                            <i class="bi bi-sparkles"></i> Motivasi Hari Ini
                        </div>
                        <p class="text-xs text-slate-200 leading-relaxed font-medium mb-4">
                            "Konsistensi mengerjakan 10–15 soal setiap hari jauh lebih efektif daripada belajar semalam penuh menjelang ujian."
                        </p>
                        <div class="pt-3 border-t border-white/10 flex items-center justify-between gap-2 text-[11px]">
                            <span class="text-slate-300">Ingin akses VIP gratis?</span>
                            <a href="{{ route('ambassador.index') }}" class="font-bold text-bisa-300 hover:text-bisa transition inline-flex items-center gap-1">
                                <span>Program Ambassador</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
