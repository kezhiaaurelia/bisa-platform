@extends('layouts.app')

@section('title', 'Event Tryout Akbar & Simulasi PTN — BISA')

@section('content')
<div class="relative overflow-hidden bg-[#FFFBF5] dark:bg-[#0B0D13] min-h-screen pb-24 transition-colors duration-200">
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
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Simulasi Tryout Nasional &amp; Drill Mandiri</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-charcoal-dark dark:text-white leading-[1.08] tracking-tight">
                        Simulasi Tryout
                        <span class="relative inline-block text-bisa">
                            Berstandar Resmi
                            <svg class="w-full h-3 -mt-0.5 text-gold/80" viewBox="0 0 260 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 9C70 3 185 2 257 8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                        Uji daya tahanmu dengan timer presisi, dapatkan analisis nilai berskala Item Response Theory (IRT), serta pantau posisimu di Ranking Nasional.
                    </p>

                    {{-- Filter Pills + CTA --}}
                    <div class="flex flex-wrap items-center gap-2 pt-2">
                        <a href="{{ route('tryouts.index', ['type' => 'all']) }}"
                           class="px-4 py-2 rounded-full text-xs font-extrabold transition {{ $selectedType === 'all' ? 'bg-charcoal-dark dark:bg-bisa text-white shadow-sm' : 'bg-white dark:bg-[#161922] text-slate-600 dark:text-slate-300 border border-charcoal/10 dark:border-white/10 hover:border-bisa' }}">
                            Semua Event
                        </a>
                        <a href="{{ route('tryouts.index', ['type' => 'snbt']) }}"
                           class="px-4 py-2 rounded-full text-xs font-extrabold transition inline-flex items-center gap-1.5 {{ $selectedType === 'snbt' ? 'bg-bisa text-white shadow-sm' : 'bg-white dark:bg-[#161922] text-slate-600 dark:text-slate-300 border border-charcoal/10 dark:border-white/10 hover:border-bisa' }}">
                            <i class="bi bi-bullseye"></i> SNBT
                        </a>
                        <a href="{{ route('tryouts.index', ['type' => 'utbk']) }}"
                           class="px-4 py-2 rounded-full text-xs font-extrabold transition inline-flex items-center gap-1.5 {{ $selectedType === 'utbk' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white dark:bg-[#161922] text-slate-600 dark:text-slate-300 border border-charcoal/10 dark:border-white/10 hover:border-blue-500' }}">
                            <i class="bi bi-laptop"></i> UTBK CAT
                        </a>
                        <a href="{{ route('tryouts.index', ['type' => 'mandiri']) }}"
                           class="px-4 py-2 rounded-full text-xs font-extrabold transition inline-flex items-center gap-1.5 {{ $selectedType === 'mandiri' ? 'bg-purple-600 text-white shadow-sm' : 'bg-white dark:bg-[#161922] text-slate-600 dark:text-slate-300 border border-charcoal/10 dark:border-white/10 hover:border-purple-500' }}">
                            <i class="bi bi-bank"></i> Ujian Mandiri (TKA)
                        </a>
                        <a href="{{ route('pricing.index') }}"
                           class="px-4 py-2 rounded-full bg-amber-100/90 dark:bg-bisa/20 text-bisa-800 dark:text-bisa-300 border border-bisa/25 hover:bg-bisa hover:text-white text-xs font-extrabold transition inline-flex items-center gap-1.5 ml-auto">
                            <i class="bi bi-star-fill text-amber-500"></i> Paket Premium
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 hidden lg:flex justify-end animate-slide-right">
                    <div class="sticker-badge bg-charcoal-dark dark:bg-[#161922] text-white border border-white/10 rounded-[28px] p-5 flex items-center gap-4 rotate-2 animate-bob-slow">
                        <span class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center text-xl shadow-md shrink-0">
                            <i class="bi bi-trophy-fill"></i>
                        </span>
                        <div>
                            <div class="text-xs font-black">Penilaian Skala IRT</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Leaderboard nasional &amp; evaluasi subtes lengkap.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 relative z-10 space-y-12 animate-fade-in-up">
        {{-- Section 1: Event Tryout Nasional --}}
        <div>
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-black text-charcoal-dark dark:text-white flex items-center gap-2">
                    <i class="bi bi-calendar-event text-bisa"></i>
                    <span>Event Tryout Akbar Nasional</span>
                </h2>
                <span class="text-xs font-bold text-slate-400">{{ $events->count() }} Event Tersedia</span>
            </div>

            @if($events->isEmpty())
                <div class="bg-white dark:bg-[#161922] rounded-[28px] p-10 text-center border border-charcoal/10 dark:border-white/10">
                    <p class="text-xs text-slate-400">Belum ada event tryout untuk kategori ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($events as $ev)
                        @php
                            $userStatus = $userRegistrations[$ev->id] ?? null;
                            $isRegistered = (bool) $userStatus;
                        @endphp

                        <div class="bg-white dark:bg-[#161922] rounded-[28px] p-6 border border-charcoal/10 dark:border-white/10 shadow-xs hover:border-bisa hover:shadow-lg transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider
                                        {{ $ev->event_type === 'snbt' ? 'bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300' : '' }}
                                        {{ $ev->event_type === 'utbk' ? 'bg-blue-100 dark:bg-blue-950/40 text-blue-800 dark:text-blue-300' : '' }}
                                        {{ $ev->event_type === 'mandiri' ? 'bg-purple-100 dark:bg-purple-950/40 text-purple-800 dark:text-purple-300' : '' }}
                                    ">
                                        {{ strtoupper($ev->event_type) }}
                                    </span>

                                    @if($ev->is_premium)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-gold/20 text-gold-dark dark:text-amber-300 border border-gold/40 flex items-center gap-1">
                                            <i class="bi bi-star-fill text-[9px]"></i> Premium
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300">
                                            Gratis
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-base font-black text-charcoal-dark dark:text-white mb-2 leading-snug">
                                    {{ $ev->title }}
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed mb-4">
                                    {{ $ev->description }}
                                </p>

                                <div class="space-y-1.5 p-3.5 rounded-2xl bg-[#FFFBF5] dark:bg-white/5 border border-amber-200/40 dark:border-white/5 text-[11px] text-slate-600 dark:text-slate-300 mb-5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-400">Jadwal Sesi:</span>
                                        <span class="font-bold">{{ $ev->start_date->format('d M') }} - {{ $ev->end_date->format('d M Y') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-400">Durasi Tes:</span>
                                        <span class="font-bold">{{ $ev->duration_minutes }} Menit (Format Asli)</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 dark:border-white/10 space-y-2.5">
                                @if(!$isRegistered)
                                    <form action="{{ route('tryouts.register', $ev->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full py-2.5 bg-bisa hover:bg-bisa-dark text-white font-extrabold text-xs rounded-full shadow-md shadow-bisa/20 transition">
                                            Daftar Event Tryout Ini
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('tryouts.start', $ev->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-full shadow-md transition flex items-center justify-center gap-1.5">
                                            <i class="bi bi-play-circle-fill"></i>
                                            <span>Mulai Pengerjaan Ujian</span>
                                        </button>
                                    </form>
                                @endif

                                <div class="text-center">
                                    <a href="{{ route('tryouts.leaderboard', $ev->id) }}" class="text-[11px] font-bold text-slate-500 hover:text-bisa inline-flex items-center gap-1">
                                        <i class="bi bi-bar-chart-line-fill"></i>
                                        <span>Lihat Ranking Nasional &amp; Leaderboard</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Section 2: Paket Drill Tryout Mandiri --}}
        <div>
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-black text-charcoal-dark dark:text-white flex items-center gap-2">
                    <i class="bi bi-layers-fill text-bisa"></i>
                    <span>Paket Drill Tryout Mandiri (Bisa Dikerjakan Kapan Saja)</span>
                </h2>
                <span class="text-xs font-bold text-slate-400">{{ $tryouts->count() }} Paket Latihan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($tryouts as $to)
                    @php $isCompleted = in_array($to->id, $completedTryouts); @endphp
                    <div class="bg-white dark:bg-[#161922] rounded-[28px] p-6 border border-charcoal/10 dark:border-white/10 shadow-xs hover:border-emerald-500/60 hover:shadow-lg transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-800 dark:text-emerald-300 text-xs font-bold rounded-full uppercase">
                                    {{ $to->category ? $to->category->name : 'Simulasi Ujian' }}
                                </span>
                                <span class="px-3 py-1 bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-300 text-xs font-semibold rounded-full flex items-center gap-1.5">
                                    <i class="bi bi-stopwatch"></i> {{ $to->duration_minutes }} Menit
                                </span>
                            </div>

                            <h3 class="text-lg font-black text-charcoal-dark dark:text-white mb-2">
                                {{ $to->title }}
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-5">
                                {{ $to->description }}
                            </p>

                            <div class="grid grid-cols-3 gap-2 p-3.5 rounded-2xl bg-[#FFFBF5] dark:bg-white/5 border border-amber-200/40 dark:border-white/5 text-center mb-5 text-xs">
                                <div>
                                    <div class="text-slate-400 text-[10px] uppercase font-bold">Jumlah Soal</div>
                                    <div class="font-black text-charcoal-dark dark:text-white text-sm mt-0.5">{{ $to->questions_count }}</div>
                                </div>
                                <div>
                                    <div class="text-slate-400 text-[10px] uppercase font-bold">Passing Grade</div>
                                    <div class="font-black text-bisa text-sm mt-0.5">{{ $to->pass_percentage }}%</div>
                                </div>
                                <div>
                                    <div class="text-slate-400 text-[10px] uppercase font-bold">Status</div>
                                    <div class="font-black text-sm mt-0.5 {{ $isCompleted ? 'text-success' : 'text-blue-600 dark:text-blue-400' }}">
                                        {{ $isCompleted ? 'Selesai' : 'Tersedia' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between">
                            <span class="text-xs text-slate-400">Gratis untuk Siswa BISA</span>
                            <a href="{{ route('quiz.show', $to->id) }}"
                               class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-full transition shadow-md inline-flex items-center gap-2">
                                <span>{{ $isCompleted ? 'Kerjakan Ulang' : 'Mulai Simulasi' }}</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
