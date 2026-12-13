@extends('layouts.app')

@section('title', 'Daftar Kuis — BISA')

@section('content')
<div class="bg-slate-50 dark:bg-[#0B0D13] min-h-screen py-10 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-white/10 shadow-xs mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6 animate-fade-in-down">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border border-purple-200/70 dark:border-purple-800/40 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                    <i class="bi bi-stopwatch-fill"></i> Mode Kuis Berwaktu
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-charcoal-dark dark:text-white tracking-tight">Kuis Berwaktu & Simulasi</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1.5 max-w-2xl leading-relaxed">
                    Uji kesiapanmu dengan batasan waktu nyata. Latih ketepatan dan manajemen waktu seperti saat ujian sesungguhnya.
                </p>
            </div>
            <a href="{{ route('map.show') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/15 text-charcoal-dark dark:text-white text-xs font-bold rounded-full transition flex items-center gap-2 self-start md:self-auto">
                <i class="bi bi-map-fill text-bisa"></i>
                <span>Kembali ke Map</span>
            </a>
        </div>

        {{-- Quiz Cards Grid --}}
        @if($quizzes->isEmpty())
            <div class="bg-white dark:bg-[#161922] rounded-3xl p-12 text-center border border-slate-200/80 dark:border-white/10 shadow-xs animate-fade-in-up">
                <div class="w-14 h-14 rounded-2xl bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-300 flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="bi bi-stopwatch"></i>
                </div>
                <h3 class="text-lg font-bold text-charcoal-dark dark:text-white">Belum Ada Kuis Tersedia</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Admin sedang menyiapkan paket kuis terbaru.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in-up">
                @foreach($quizzes as $quiz)
                    <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 border border-slate-200/80 dark:border-white/10 shadow-xs hover:border-bisa dark:hover:border-bisa hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-3 py-1 bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 text-[11px] font-bold rounded-full uppercase">
                                    {{ $quiz->category ? $quiz->category->name : 'Kuis' }}
                                </span>
                                <span class="px-2.5 py-1 bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 text-[11px] font-semibold rounded-full flex items-center gap-1">
                                    <i class="bi bi-clock"></i>
                                    {{ $quiz->duration_minutes }} Menit
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-charcoal-dark dark:text-white mb-2">
                                {{ $quiz->title }}
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed mb-4">
                                {{ $quiz->description }}
                            </p>

                            <div class="flex items-center gap-4 text-xs text-slate-500 dark:text-slate-400 mb-6">
                                <div class="flex items-center gap-1.5">
                                    <i class="bi bi-card-checklist text-bisa"></i>
                                    <span>{{ $quiz->questions_count }} Soal</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <i class="bi bi-bullseye text-emerald-500"></i>
                                    <span>Passing: {{ $quiz->pass_percentage }}%</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                            <a href="{{ route('quiz.show', $quiz->id) }}"
                               class="w-full py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-full transition shadow-md shadow-purple-600/20 flex items-center justify-center gap-2">
                                <span>Ikuti Kuis</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
