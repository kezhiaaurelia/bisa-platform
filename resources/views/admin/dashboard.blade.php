@extends('layouts.admin')

@section('title', 'Dashboard Administrator — BISA')
@section('page_title', 'Dashboard Administrator')

@section('content')
@php
    $totalSessions = $totalPractices + $totalQuizzes + $totalTryouts;
    $activeRate = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0;
    $vipRate = $totalUsers > 0 ? round(($premiumUsers / $totalUsers) * 100) : 0;
    $avgQuestionsPerSubject = $subjectsCount > 0 ? number_format($totalQuestions / $subjectsCount, 1) : '0';

    // Mode proportions for Donut SVG (r=44, C=276.46)
    $donutR = 44;
    $donutC = 2 * pi() * $donutR;
    $sessionDenom = max(1, $totalSessions);

    $practicePct = $totalSessions > 0 ? round(($totalPractices / $sessionDenom) * 100) : 0;
    $quizPct = $totalSessions > 0 ? round(($totalQuizzes / $sessionDenom) * 100) : 0;
    $tryoutPct = $totalSessions > 0 ? max(0, 100 - $practicePct - $quizPct) : 0;

    $practiceArc = ($practicePct / 100) * $donutC;
    $quizArc = ($quizPct / 100) * $donutC;
    $tryoutArc = ($tryoutPct / 100) * $donutC;

    $quizOffset = -$practiceArc;
    $tryoutOffset = -($practiceArc + $quizArc);
@endphp

<div class="space-y-6 animate-fade-in-up" x-data="adminDashboard()">

    {{-- 1. Executive Header & Workflow Quick Actions --}}
    <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-bisa-50 dark:bg-bisa/15 text-bisa-700 dark:text-bisa-300 border border-bisa/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Berjalan Normal
                </span>
                @if($pendingTickets > 0)
                    <a href="{{ route('admin.moderation.index') }}"
                       class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-300 border border-rose-200 dark:border-rose-800/40 hover:bg-rose-100 transition">
                        <i class="bi bi-exclamation-circle-fill text-[10px]"></i>
                        <span>{{ $pendingTickets }} tiket menunggu respons</span>
                    </a>
                @endif
            </div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Ringkasan Platform BISA</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Pantau metrik pertumbuhan siswa, distribusi belajar, kesiapan bank soal, dan operasional harian.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.import.index') }}"
               class="px-4 py-2 bg-white dark:bg-[#161922] border border-slate-200 dark:border-white/10 hover:border-bisa text-slate-700 dark:text-slate-200 text-xs font-bold rounded-full transition flex items-center gap-2 shadow-2xs">
                <i class="bi bi-file-earmark-arrow-up text-bisa"></i>
                <span>Import Soal</span>
            </a>
            <a href="{{ route('admin.questions.create') }}"
               class="px-4 py-2 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-full transition shadow-md shadow-bisa/20 flex items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Soal</span>
            </a>
            <a href="{{ route('admin.quizzes.create') }}"
               class="px-4 py-2 bg-slate-900 dark:bg-white/10 hover:bg-black dark:hover:bg-white/15 text-white text-xs font-bold rounded-full transition flex items-center gap-2">
                <i class="bi bi-stopwatch"></i>
                <span>Buat Kuis</span>
            </a>
            <a href="{{ route('admin.tryout-events.create') }}"
               class="px-4 py-2 bg-white dark:bg-[#161922] border border-slate-200 dark:border-white/10 hover:border-emerald-500 text-slate-700 dark:text-slate-200 text-xs font-bold rounded-full transition flex items-center gap-2 shadow-2xs">
                <i class="bi bi-trophy text-emerald-500"></i>
                <span>Event Tryout</span>
            </a>
        </div>
    </section>

    {{-- 2. Primary KPI Bento Grid (4 Balanced Cards with Tabular Numbers) --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- KPI 1: Total Siswa & Engagement --}}
        <div class="bg-white dark:bg-[#161922] p-5 rounded-3xl border border-slate-200/80 dark:border-white/10 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Siswa</span>
                <span class="w-9 h-9 rounded-2xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center text-base">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <div class="flex items-baseline gap-2.5">
                <span class="text-3xl font-black text-slate-900 dark:text-white tabular-nums" data-countup="{{ $totalUsers }}">{{ number_format($totalUsers) }}</span>
                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300">
                    {{ $activeRate }}% aktif
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-white/10 text-[11px] text-slate-500 dark:text-slate-400 flex items-center justify-between">
                <span>VIP: <strong class="text-bisa">{{ number_format($premiumUsers) }}</strong> ({{ $vipRate }}%)</span>
                <a href="{{ route('admin.users.index') }}" class="text-bisa font-bold hover:underline inline-flex items-center gap-1">
                    <span>Kelola</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        {{-- KPI 2: Bank Soal & Kurikulum --}}
        <div class="bg-white dark:bg-[#161922] p-5 rounded-3xl border border-slate-200/80 dark:border-white/10 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Bank Soal Aktif</span>
                <span class="w-9 h-9 rounded-2xl bg-bisa-50 dark:bg-bisa/15 text-bisa flex items-center justify-center text-base">
                    <i class="bi bi-journal-text"></i>
                </span>
            </div>
            <div class="flex items-baseline gap-2.5">
                <span class="text-3xl font-black text-slate-900 dark:text-white tabular-nums" data-countup="{{ $totalQuestions }}">{{ number_format($totalQuestions) }}</span>
                <span class="text-[11px] text-slate-400 font-semibold">butir soal</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-white/10 text-[11px] text-slate-500 dark:text-slate-400 flex items-center justify-between">
                <span>{{ $categoriesCount }} Kategori • {{ $subjectsCount }} Subtes</span>
                <a href="{{ route('admin.questions.index') }}" class="text-bisa font-bold hover:underline inline-flex items-center gap-1">
                    <span>Bank Soal</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        {{-- KPI 3: Aktivitas Pembelajaran & Proporsi --}}
        <div class="bg-white dark:bg-[#161922] p-5 rounded-3xl border border-slate-200/80 dark:border-white/10 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Aktivitas Ujian</span>
                <span class="w-9 h-9 rounded-2xl bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 flex items-center justify-center text-base">
                    <i class="bi bi-activity"></i>
                </span>
            </div>
            <div class="flex items-baseline gap-2.5">
                <span class="text-3xl font-black text-slate-900 dark:text-white tabular-nums" data-countup="{{ $totalSessions }}">{{ number_format($totalSessions) }}</span>
                <span class="text-[11px] text-slate-400 font-semibold">total sesi</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-white/10 space-y-1.5">
                <div class="w-full h-1.5 rounded-full bg-slate-100 dark:bg-white/10 overflow-hidden flex">
                    @if($totalSessions > 0)
                        <div class="h-full bg-bisa" style="width: {{ $practicePct }}%" title="Latihan: {{ $practicePct }}%"></div>
                        <div class="h-full bg-blue-500" style="width: {{ $quizPct }}%" title="Kuis: {{ $quizPct }}%"></div>
                        <div class="h-full bg-emerald-500" style="width: {{ $tryoutPct }}%" title="Tryout: {{ $tryoutPct }}%"></div>
                    @endif
                </div>
                <div class="text-[10px] text-slate-400 flex items-center justify-between">
                    <span>Latihan: <strong class="text-slate-700 dark:text-slate-200">{{ $totalPractices }}</strong></span>
                    <span>Kuis: <strong class="text-slate-700 dark:text-slate-200">{{ $totalQuizzes }}</strong></span>
                    <span>TO: <strong class="text-slate-700 dark:text-slate-200">{{ $totalTryouts }}</strong></span>
                </div>
            </div>
        </div>

        {{-- KPI 4: Pendapatan Premium --}}
        <div class="bg-white dark:bg-[#161922] p-5 rounded-3xl border border-slate-200/80 dark:border-white/10 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pendapatan VIP</span>
                <span class="w-9 h-9 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-base">
                    <i class="bi bi-wallet2"></i>
                </span>
            </div>
            <div class="text-2xl sm:text-[26px] font-black text-emerald-600 dark:text-emerald-400 tabular-nums truncate leading-9">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-white/10 text-[11px] text-slate-500 dark:text-slate-400 flex items-center justify-between">
                <span>{{ $activeTryoutEvents }} event terbit</span>
                <a href="{{ route('admin.transactions.index') }}" class="text-bisa font-bold hover:underline inline-flex items-center gap-1">
                    <span>Transaksi</span> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- 3. Data Visualization & Operational Insights (7 + 5 cols) --}}
    <section class="grid lg:grid-cols-12 gap-6 items-stretch">

        {{-- Left (7 cols): SVG Donut + Mode Breakdown --}}
        <div class="lg:col-span-7 bg-white dark:bg-[#161922] rounded-3xl p-6 border border-slate-200/80 dark:border-white/10 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                            <i class="bi bi-pie-chart-fill text-bisa"></i>
                            <span>Distribusi Aktivitas Pembelajaran</span>
                        </h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Proporsi sesi belajar siswa berdasarkan mode pengerjaan</p>
                    </div>
                    <a href="{{ route('admin.analytics.index') }}"
                       class="text-[11px] font-bold px-3 py-1.5 rounded-full bg-slate-100 dark:bg-white/5 hover:bg-bisa-50 dark:hover:bg-bisa/15 text-slate-600 dark:text-slate-300 hover:text-bisa transition">
                        Analitik Lengkap →
                    </a>
                </div>

                <div class="grid sm:grid-cols-12 gap-6 items-center">
                    {{-- Clean SVG Donut Chart --}}
                    <div class="sm:col-span-5 flex items-center justify-center">
                        <div class="relative w-36 h-36 flex items-center justify-center">
                            <svg class="w-36 h-36 -rotate-90" viewBox="0 0 110 110">
                                <circle cx="55" cy="55" r="{{ $donutR }}" stroke="currentColor" stroke-width="12" fill="transparent"
                                        class="text-slate-100 dark:text-white/10" />
                                @if($totalSessions > 0)
                                    @if($practicePct > 0)
                                        <circle cx="55" cy="55" r="{{ $donutR }}" stroke="currentColor" stroke-width="12" fill="transparent"
                                                stroke-dasharray="{{ $practiceArc }} {{ $donutC }}"
                                                stroke-dashoffset="0"
                                                class="text-bisa transition-opacity duration-200"
                                                :class="hoveredMode && hoveredMode !== 'practice' ? 'opacity-30' : 'opacity-100'" />
                                    @endif
                                    @if($quizPct > 0)
                                        <circle cx="55" cy="55" r="{{ $donutR }}" stroke="currentColor" stroke-width="12" fill="transparent"
                                                stroke-dasharray="{{ $quizArc }} {{ $donutC }}"
                                                stroke-dashoffset="{{ $quizOffset }}"
                                                class="text-blue-500 transition-opacity duration-200"
                                                :class="hoveredMode && hoveredMode !== 'quiz' ? 'opacity-30' : 'opacity-100'" />
                                    @endif
                                    @if($tryoutPct > 0)
                                        <circle cx="55" cy="55" r="{{ $donutR }}" stroke="currentColor" stroke-width="12" fill="transparent"
                                                stroke-dasharray="{{ $tryoutArc }} {{ $donutC }}"
                                                stroke-dashoffset="{{ $tryoutOffset }}"
                                                class="text-emerald-500 transition-opacity duration-200"
                                                :class="hoveredMode && hoveredMode !== 'tryout' ? 'opacity-30' : 'opacity-100'" />
                                    @endif
                                @endif
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-2xl font-black text-slate-900 dark:text-white tabular-nums leading-none">{{ number_format($totalSessions) }}</span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-1">Total Sesi</span>
                            </div>
                        </div>
                    </div>

                    {{-- Interactive Mode Legend & Bars --}}
                    @php
                        $modeRows = [
                            ['key' => 'practice', 'label' => 'Mode Latihan', 'val' => $totalPractices, 'pct' => $practicePct, 'dot' => 'bg-bisa', 'bar' => 'bg-bisa'],
                            ['key' => 'quiz', 'label' => 'Mode Kuis', 'val' => $totalQuizzes, 'pct' => $quizPct, 'dot' => 'bg-blue-500', 'bar' => 'bg-blue-500'],
                            ['key' => 'tryout', 'label' => 'Simulasi Tryout', 'val' => $totalTryouts, 'pct' => $tryoutPct, 'dot' => 'bg-emerald-500', 'bar' => 'bg-emerald-500'],
                        ];
                    @endphp

                    <div class="sm:col-span-7 space-y-4">
                        @foreach($modeRows as $row)
                            <div @mouseenter="hoveredMode = '{{ $row['key'] }}'"
                                 @mouseleave="hoveredMode = null"
                                 class="p-2.5 -mx-2.5 rounded-2xl hover:bg-slate-50 dark:hover:bg-white/[0.03] transition cursor-default">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $row['dot'] }}"></span>
                                        <span>{{ $row['label'] }}</span>
                                    </span>
                                    <span class="font-black text-slate-900 dark:text-white tabular-nums">
                                        {{ number_format($row['val']) }} <span class="text-slate-400 font-semibold">({{ $row['pct'] }}%)</span>
                                    </span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-white/10 overflow-hidden">
                                    <div class="h-full {{ $row['bar'] }} rounded-full transition-all duration-700"
                                         style="width: {{ max(3, $row['pct']) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Curriculum Insight Footer --}}
            <div class="mt-6 pt-4 border-t border-slate-100 dark:border-white/10 flex flex-wrap items-center justify-between gap-3 text-[11px] text-slate-500 dark:text-slate-400">
                <div class="flex items-center gap-2">
                    <i class="bi bi-lightbulb-fill text-amber-500"></i>
                    <span>Rata-rata kepadatan bank soal: <strong class="text-slate-800 dark:text-slate-200">{{ $avgQuestionsPerSubject }} soal / subtes</strong></span>
                </div>
                <span class="text-slate-400">{{ number_format($activeUsers) }} siswa aktif dalam 30 hari</span>
            </div>
        </div>

        {{-- Right (5 cols): Operational Status & Workflow Shortcuts --}}
        <div class="lg:col-span-5 bg-white dark:bg-[#161922] rounded-3xl p-6 border border-slate-200/80 dark:border-white/10 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900 dark:text-white">Insight & Kontrol Operasional</h2>
                        <p class="text-[11px] text-slate-400">Ringkasan modul aktif dan antrean tindak lanjut</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.tryout-events.index') }}"
                       class="p-4 rounded-2xl bg-slate-50/80 dark:bg-white/[0.03] hover:bg-bisa-50/40 dark:hover:bg-white/[0.06] border border-slate-200/70 dark:border-white/10 hover:border-bisa transition group">
                        <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                            <span class="font-bold text-[11px]">Event Tryout</span>
                            <i class="bi bi-trophy text-bisa"></i>
                        </div>
                        <div class="text-2xl font-black text-slate-900 dark:text-white tabular-nums">{{ $activeTryoutEvents }}</div>
                        <div class="text-[10px] text-slate-400 mt-0.5 group-hover:text-bisa transition">Kelola jadwal →</div>
                    </a>

                    <a href="{{ route('admin.live-classes.index') }}"
                       class="p-4 rounded-2xl bg-slate-50/80 dark:bg-white/[0.03] hover:bg-blue-50/40 dark:hover:bg-white/[0.06] border border-slate-200/70 dark:border-white/10 hover:border-blue-500 transition group">
                        <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                            <span class="font-bold text-[11px]">Kelas Live</span>
                            <i class="bi bi-camera-video text-blue-500"></i>
                        </div>
                        <div class="text-2xl font-black text-slate-900 dark:text-white tabular-nums">{{ $liveClassesCount }}</div>
                        <div class="text-[10px] text-slate-400 mt-0.5 group-hover:text-blue-500 transition">Atur sesi →</div>
                    </a>

                    <a href="{{ route('admin.moderation.index') }}"
                       class="p-4 rounded-2xl {{ $pendingTickets > 0 ? 'bg-rose-50/70 dark:bg-rose-950/25 border-rose-200 dark:border-rose-800/40' : 'bg-slate-50/80 dark:bg-white/[0.03] border-slate-200/70 dark:border-white/10' }} hover:border-rose-500 border transition group">
                        <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                            <span class="font-bold text-[11px]">Tiket Terbuka</span>
                            <i class="bi bi-chat-square-dots text-rose-500"></i>
                        </div>
                        <div class="text-2xl font-black {{ $pendingTickets > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-white' }} tabular-nums">{{ $pendingTickets }}</div>
                        <div class="text-[10px] text-slate-400 mt-0.5 group-hover:text-rose-500 transition">Buka moderasi →</div>
                    </a>

                    <a href="{{ route('admin.analytics.index') }}"
                       class="p-4 rounded-2xl bg-slate-50/80 dark:bg-white/[0.03] hover:bg-emerald-50/40 dark:hover:bg-white/[0.06] border border-slate-200/70 dark:border-white/10 hover:border-emerald-500 transition group">
                        <div class="flex items-center justify-between text-slate-500 dark:text-slate-400 mb-2">
                            <span class="font-bold text-[11px]">Ambassador</span>
                            <i class="bi bi-megaphone text-emerald-500"></i>
                        </div>
                        <div class="text-2xl font-black text-slate-900 dark:text-white tabular-nums">{{ $ambassadorsCount }}</div>
                        <div class="text-[10px] text-slate-400 mt-0.5 group-hover:text-emerald-500 transition">Lihat laporan →</div>
                    </a>
                </div>
            </div>

            {{-- Quick Admin Links --}}
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-white/10 flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.categories.index') }}" class="px-3 py-1.5 rounded-full bg-slate-100 dark:bg-white/5 hover:bg-bisa-50 dark:hover:bg-bisa/15 text-[11px] font-bold text-slate-600 dark:text-slate-300 hover:text-bisa transition">
                    <i class="bi bi-folder2-open mr-1"></i> Kategori
                </a>
                <a href="{{ route('admin.subjects.index') }}" class="px-3 py-1.5 rounded-full bg-slate-100 dark:bg-white/5 hover:bg-bisa-50 dark:hover:bg-bisa/15 text-[11px] font-bold text-slate-600 dark:text-slate-300 hover:text-bisa transition">
                    <i class="bi bi-journals mr-1"></i> Mapel
                </a>
                <a href="{{ route('admin.quizzes.index') }}" class="px-3 py-1.5 rounded-full bg-slate-100 dark:bg-white/5 hover:bg-bisa-50 dark:hover:bg-bisa/15 text-[11px] font-bold text-slate-600 dark:text-slate-300 hover:text-bisa transition">
                    <i class="bi bi-stopwatch mr-1"></i> Kuis & Durasi
                </a>
            </div>
        </div>
    </section>

    {{-- 4. Clean Data Presentation Row: Recent Students (5 cols) & Recent Attempts Table (7 cols) --}}
    <section class="grid xl:grid-cols-12 gap-6 items-start">

        {{-- Latest Registered Students --}}
        <div class="xl:col-span-5 bg-white dark:bg-[#161922] rounded-3xl p-6 border border-slate-200/80 dark:border-white/10 shadow-xs">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Siswa Terdaftar Terbaru</h3>
                    <p class="text-[11px] text-slate-400">6 pendaftar akun siswa terkini</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-bisa hover:underline">Semua User →</a>
            </div>

            <div class="relative mb-4">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input x-model="userSearch" type="text" placeholder="Cari nama atau email siswa..."
                       class="w-full pl-9 pr-4 py-2 rounded-full border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20 transition">
            </div>

            <div class="divide-y divide-slate-100 dark:divide-white/5">
                @forelse($latestUsers as $u)
                    <div x-show="!userSearch || {{ Js::from(strtolower($u->name . ' ' . $u->email)) }}.includes(userSearch.toLowerCase())"
                         class="flex items-center justify-between gap-3 py-3 first:pt-1 last:pb-1 text-xs">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-full bg-bisa-100 dark:bg-bisa/20 text-bisa font-extrabold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-bold text-slate-900 dark:text-white truncate">{{ $u->name }}</span>
                                    @if($u->isPremium())
                                        <span class="px-1.5 py-0.5 rounded-full text-[9px] font-black bg-amber-100 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 uppercase">VIP</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-400 truncate">{{ $u->email }}</div>
                            </div>
                        </div>
                        <span class="text-[11px] text-slate-400 tabular-nums shrink-0">
                            {{ $u->created_at->format('d M Y') }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">
                        <i class="bi bi-people text-2xl block mb-1.5 opacity-40"></i>
                        Belum ada data siswa terdaftar.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Student Attempts Table --}}
        <div class="xl:col-span-7 bg-white dark:bg-[#161922] rounded-3xl p-6 border border-slate-200/80 dark:border-white/10 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Aktivitas Pengerjaan Terbaru</h3>
                    <p class="text-[11px] text-slate-400">Log pengerjaan latihan, kuis, dan tryout terkini</p>
                </div>

                <div class="flex items-center gap-1 bg-slate-100 dark:bg-white/5 p-1 rounded-full border border-slate-200/60 dark:border-white/10 text-[11px] font-bold">
                    <button @click="attemptFilter = 'all'" type="button"
                            :class="attemptFilter === 'all' ? 'bg-white dark:bg-bisa text-slate-900 dark:text-white shadow-2xs' : 'text-slate-500 dark:text-slate-400'"
                            class="px-3 py-1 rounded-full transition">Semua</button>
                    <button @click="attemptFilter = 'practice'" type="button"
                            :class="attemptFilter === 'practice' ? 'bg-white dark:bg-bisa text-slate-900 dark:text-white shadow-2xs' : 'text-slate-500 dark:text-slate-400'"
                            class="px-3 py-1 rounded-full transition">Latihan</button>
                    <button @click="attemptFilter = 'quiz'" type="button"
                            :class="attemptFilter === 'quiz' ? 'bg-white dark:bg-bisa text-slate-900 dark:text-white shadow-2xs' : 'text-slate-500 dark:text-slate-400'"
                            class="px-3 py-1 rounded-full transition">Kuis</button>
                    <button @click="attemptFilter = 'tryout'" type="button"
                            :class="attemptFilter === 'tryout' ? 'bg-white dark:bg-bisa text-slate-900 dark:text-white shadow-2xs' : 'text-slate-500 dark:text-slate-400'"
                            class="px-3 py-1 rounded-full transition">Tryout</button>
                </div>
            </div>

            @if($latestAttempts->isEmpty())
                <div class="text-center py-10 text-xs text-slate-400">
                    <i class="bi bi-activity text-2xl block mb-1.5 opacity-40"></i>
                    Belum ada aktivitas pengerjaan siswa.
                </div>
            @else
                <div class="overflow-x-auto -mx-2 px-2">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 dark:border-white/10 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-2.5 pr-3">Siswa</th>
                                <th class="py-2.5 px-3">Materi / Paket</th>
                                <th class="py-2.5 px-3">Mode</th>
                                <th class="py-2.5 px-3 text-right">Skor</th>
                                <th class="py-2.5 pl-3 text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                            @foreach($latestAttempts as $att)
                                <tr x-show="attemptFilter === 'all' || attemptFilter === '{{ $att->type }}'"
                                    class="hover:bg-slate-50/70 dark:hover:bg-white/[0.02] transition-colors">
                                    <td class="py-3 pr-3 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                        {{ $att->user ? $att->user->name : 'Siswa' }}
                                    </td>
                                    <td class="py-3 px-3 text-slate-600 dark:text-slate-300 max-w-[190px] truncate">
                                        {{ $att->quiz ? $att->quiz->title : ($att->subject ? $att->subject->name : 'Latihan Mandiri') }}
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                            {{ $att->type === 'practice' ? 'bg-bisa-50 dark:bg-bisa/15 text-bisa-700 dark:text-bisa-300' : '' }}
                                            {{ $att->type === 'quiz' ? 'bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300' : '' }}
                                            {{ $att->type === 'tryout' ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300' : '' }}
                                        ">
                                            {{ $att->type }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full font-black tabular-nums {{ $att->score >= 70 ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400' : 'bg-bisa-50 dark:bg-bisa/15 text-bisa' }}">
                                            {{ number_format($att->score, 0) }}
                                        </span>
                                    </td>
                                    <td class="py-3 pl-3 text-right text-[11px] text-slate-400 whitespace-nowrap">
                                        {{ $att->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

</div>

@push('scripts')
<script>
    function adminDashboard() {
        return {
            userSearch: '',
            attemptFilter: 'all',
            hoveredMode: null,
            init() {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    return;
                }
                document.querySelectorAll('[data-countup]').forEach(el => {
                    const target = parseInt(el.dataset.countup, 10) || 0;
                    if (target <= 0) return;
                    let current = 0;
                    const step = Math.max(1, Math.ceil(target / 18));
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            el.textContent = target.toLocaleString('id-ID');
                            clearInterval(timer);
                        } else {
                            el.textContent = current.toLocaleString('id-ID');
                        }
                    }, 22);
                });
            }
        };
    }
</script>
@endpush
@endsection
