@extends('layouts.app')

@section('title', 'Perkembangan Belajar Saya — BISA')

@section('content')
<div class="bg-slate-50 dark:bg-[#0B0D13] min-h-screen py-10 transition-colors duration-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header Banner --}}
        <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-white/10 shadow-xs mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6 animate-fade-in-down">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-bisa-50 dark:bg-bisa/15 text-bisa-700 dark:text-bisa-300 border border-bisa/20 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                    <i class="bi bi-graph-up-arrow"></i> Progress Tracking
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-charcoal-dark dark:text-white tracking-tight">Perkembangan Belajar Saya</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1.5 max-w-xl leading-relaxed">
                    Pantau target, lihat akumulasi pengerjaan soal, dan evaluasi subtes yang perlu diperkuat.
                </p>
            </div>
            <a href="{{ route('map.show') }}" class="px-5 py-2.5 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-full transition shadow-md shadow-bisa/20 flex items-center gap-2 self-start md:self-auto">
                <i class="bi bi-map-fill"></i>
                <span>Lanjut ke Peta Belajar</span>
            </a>
        </div>

        <div class="grid lg:grid-cols-3 gap-8 animate-fade-in-up">

            {{-- Left 2 cols: Progress bars and mastery cards --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Category Progress Bars --}}
                <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-white/10 shadow-xs">
                    <h3 class="text-sm font-extrabold text-charcoal-dark dark:text-white uppercase tracking-wider mb-6 flex items-center gap-2">
                        <i class="bi bi-bar-chart-fill text-bisa"></i>
                        <span>Progress Kategori Persiapan</span>
                    </h3>

                    <div class="space-y-6">
                        @foreach($categoryProgress as $slug => $data)
                            <div>
                                <div class="flex items-center justify-between text-xs mb-2">
                                    <span class="font-extrabold text-charcoal-dark dark:text-white text-sm">{{ $data['name'] }}</span>
                                    <span class="font-black text-bisa text-sm">{{ $data['percentage'] }}%</span>
                                </div>
                                <div class="w-full h-3 bg-slate-100 dark:bg-white/10 rounded-full overflow-hidden p-0.5">
                                    <div class="h-full rounded-full transition-all duration-1000
                                        {{ $slug === 'tka' ? 'bg-bisa' : ($slug === 'snbt' ? 'bg-gold' : 'bg-info') }}
                                    " style="width: {{ max(4, $data['percentage']) }}%"></div>
                                </div>
                                <div class="text-[11px] text-slate-400 mt-1.5 flex justify-between">
                                    <span>Tingkat Penguasaan</span>
                                    <span>{{ $data['completed'] }} dari {{ max(1, $data['total']) }} level selesai</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Subject Mastery Analysis (Paling Dikuasai vs Perlu Ditingkatkan) --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    {{-- Most Mastered --}}
                    <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 border border-emerald-200/70 dark:border-emerald-800/40 shadow-xs relative overflow-hidden">
                        <div class="flex items-center gap-2 text-xs font-bold text-success uppercase tracking-wider mb-2">
                            <i class="bi bi-trophy-fill"></i> Paling Dikuasai
                        </div>
                        @if($strongestSubject)
                            <h4 class="text-lg font-black text-charcoal-dark dark:text-white mb-1">
                                {{ $strongestSubject->subject ? $strongestSubject->subject->name : 'Subtes Pilihan' }}
                            </h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Rata-rata Skor: <strong class="text-success text-sm">{{ number_format($strongestSubject->avg_score, 1) }}</strong></p>
                            <span class="text-[11px] text-slate-400">{{ $strongestSubject->total_attempts }} kali dikerjakan</span>
                        @else
                            <p class="text-xs text-slate-400">Kerjakan latihan untuk melihat subtes terkuatmu.</p>
                        @endif
                    </div>

                    {{-- Needs Improvement --}}
                    <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 border border-amber-200/70 dark:border-amber-800/40 shadow-xs relative overflow-hidden">
                        <div class="flex items-center gap-2 text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider mb-2">
                            <i class="bi bi-lightning-charge-fill"></i> Perlu Ditingkatkan
                        </div>
                        @if($weakestSubject)
                            <h4 class="text-lg font-black text-charcoal-dark dark:text-white mb-1">
                                {{ $weakestSubject->subject ? $weakestSubject->subject->name : 'Subtes Evaluasi' }}
                            </h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Rata-rata Skor: <strong class="text-amber-600 dark:text-amber-400 text-sm">{{ number_format($weakestSubject->avg_score, 1) }}</strong></p>
                            <a href="{{ route('practice.start', $weakestSubject->subject_id) }}" class="text-[11px] font-bold text-bisa hover:underline inline-flex items-center gap-1">
                                <span>Latih subtes ini lagi</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <p class="text-xs text-slate-400">Belum cukup data analisis.</p>
                        @endif
                    </div>
                </div>

                {{-- Tabs: Riwayat Latihan vs Riwayat Kuis --}}
                <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-white/10 shadow-xs">
                    <h3 class="text-sm font-extrabold text-charcoal-dark dark:text-white uppercase tracking-wider mb-6 flex items-center gap-2">
                        <i class="bi bi-clock-history text-bisa"></i>
                        <span>Riwayat Aktivitas</span>
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Latihan Terakhir</h4>
                            @if($practiceHistory->isEmpty())
                                <p class="text-xs text-slate-400">Belum ada riwayat latihan.</p>
                            @else
                                <div class="space-y-2">
                                    @foreach($practiceHistory as $p)
                                        <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-100 dark:border-white/5 text-xs">
                                            <span class="font-bold text-charcoal-dark dark:text-white">{{ $p->subject ? $p->subject->name : 'Latihan Mandiri' }}</span>
                                            <div class="flex items-center gap-4 shrink-0">
                                                <span class="text-slate-400 hidden sm:inline">{{ $p->created_at->diffForHumans() }}</span>
                                                <span class="font-bold text-success">{{ number_format($p->score, 0) }} Poin</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Kuis & Tryout Terakhir</h4>
                            @if($quizHistory->isEmpty())
                                <p class="text-xs text-slate-400">Belum ada riwayat kuis.</p>
                            @else
                                <div class="space-y-2">
                                    @foreach($quizHistory as $q)
                                        <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-100 dark:border-white/5 text-xs">
                                            <span class="font-bold text-charcoal-dark dark:text-white">{{ $q->quiz ? $q->quiz->title : 'Kuis' }}</span>
                                            <div class="flex items-center gap-4 shrink-0">
                                                <span class="text-slate-400 hidden sm:inline">{{ $q->created_at->diffForHumans() }}</span>
                                                <span class="font-bold text-purple-600 dark:text-purple-400">{{ number_format($q->score, 0) }} Poin</span>
                                                <a href="{{ route('results.show', $q->id) }}" class="px-3 py-1 rounded-full bg-bisa-50 dark:bg-bisa/15 text-bisa font-bold hover:bg-bisa hover:text-white transition">Review</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- Right col: Overall metrics overview --}}
            <div class="space-y-6">
                <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 border border-slate-200/80 dark:border-white/10 shadow-xs">
                    <h3 class="text-xs font-extrabold text-charcoal-dark dark:text-white uppercase tracking-wider mb-6 flex items-center gap-2">
                        <i class="bi bi-award-fill text-bisa"></i>
                        <span>Akumulasi Belajar</span>
                    </h3>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-bisa-50/70 dark:bg-bisa/10 border border-bisa/15">
                            <span class="text-xs font-semibold text-charcoal dark:text-slate-200">Total Soal Dijawab</span>
                            <span class="text-lg font-black text-bisa">{{ $totalQuestions }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/50 dark:border-emerald-800/30">
                            <span class="text-xs font-semibold text-charcoal dark:text-slate-200">Jawaban Benar</span>
                            <span class="text-lg font-black text-success">{{ $totalCorrect }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200/50 dark:border-rose-800/30">
                            <span class="text-xs font-semibold text-charcoal dark:text-slate-200">Jawaban Salah</span>
                            <span class="text-lg font-black text-danger">{{ $totalIncorrect }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-purple-50/70 dark:bg-purple-950/30 border border-purple-200/50 dark:border-purple-800/30">
                            <span class="text-xs font-semibold text-charcoal dark:text-slate-200">Kuis Selesai</span>
                            <span class="text-lg font-black text-purple-700 dark:text-purple-300">{{ $totalQuizzes }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-teal-50/70 dark:bg-teal-950/30 border border-teal-200/50 dark:border-teal-800/30">
                            <span class="text-xs font-semibold text-charcoal dark:text-slate-200">Tryout Diikuti</span>
                            <span class="text-lg font-black text-teal-700 dark:text-teal-300">{{ $totalTryouts }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10">
                            <span class="text-xs font-semibold text-charcoal dark:text-slate-200">Rata-Rata Nilai</span>
                            <span class="text-lg font-black text-charcoal-dark dark:text-white">{{ number_format($avgScore, 1) }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
