@extends('layouts.app')

@section('title', $quiz->title . ' — BISA')

@section('content')
<div class="bg-slate-50 dark:bg-[#0B0D13] min-h-screen py-12 transition-colors duration-200">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 sm:p-10 border border-slate-200/80 dark:border-white/10 shadow-sm animate-fade-in-up">

            <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border border-purple-200/70 dark:border-purple-800/40 rounded-full text-xs font-bold uppercase tracking-wider">
                    <i class="bi bi-stopwatch-fill"></i> Mode Kuis Berwaktu
                </span>
                @if($quiz->subject)
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-semibold">• {{ $quiz->subject->name }}</span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-charcoal-dark dark:text-white tracking-tight mb-3">
                {{ $quiz->title }}
            </h1>

            <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-8">
                {{ $quiz->description ?? 'Kuis ini dirancang untuk mensimulasikan situasi ujian nyata dengan batasan waktu.' }}
            </p>

            {{-- Rules and Info Cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 text-center">
                    <div class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mb-1">Durasi</div>
                    <div class="text-xl font-black text-charcoal-dark dark:text-white">{{ $quiz->duration_minutes }} Menit</div>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10 text-center">
                    <div class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mb-1">Jumlah Soal</div>
                    <div class="text-xl font-black text-charcoal-dark dark:text-white">{{ $quiz->questions_count }} Soal</div>
                </div>
                <div class="p-4 rounded-2xl bg-bisa-50/70 dark:bg-bisa/10 border border-bisa/20 text-center col-span-2 sm:col-span-1">
                    <div class="text-[11px] text-bisa-700 dark:text-bisa-300 font-bold uppercase tracking-wider mb-1">Target Nilai</div>
                    <div class="text-xl font-black text-bisa">{{ $quiz->pass_percentage }}%</div>
                </div>
            </div>

            {{-- Crucial instructions --}}
            <div class="bg-amber-50/90 dark:bg-amber-950/30 rounded-2xl p-5 border border-amber-200/80 dark:border-amber-700/40 mb-8 space-y-2 text-xs text-amber-900 dark:text-amber-200 leading-relaxed">
                <div class="font-bold flex items-center gap-2 text-sm">
                    <i class="bi bi-exclamation-triangle-fill text-amber-500"></i>
                    <span>Perhatian Penting Pengerjaan Kuis</span>
                </div>
                <ul class="list-disc list-inside space-y-1.5 pl-1 text-slate-700 dark:text-slate-300">
                    <li>Timer akan langsung berjalan begitu kuis dimulai.</li>
                    <li><strong>Status benar atau salah TIDAK akan ditampilkan</strong> saat Anda menjawab soal.</li>
                    <li>Anda bebas berpindah ke soal manapun dan mengubah jawaban sebelum waktu berakhir.</li>
                    <li>Jika waktu habis, kuis akan <strong>otomatis tersubmit</strong> dan jawaban tersimpan.</li>
                    <li>Nilai dan pembahasan lengkap untuk setiap nomor akan terbuka di halaman hasil setelah kuis berakhir.</li>
                </ul>
            </div>

            {{-- Past attempt info if exists --}}
            @if($pastAttempts->isNotEmpty())
                <div class="mb-8 p-4 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-200/70 dark:border-white/10">
                    <div class="text-xs font-bold text-charcoal-dark dark:text-white mb-2 flex items-center gap-1.5">
                        <i class="bi bi-clock-history text-bisa"></i>
                        <span>Riwayat Pengerjaan Terakhir Anda</span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 dark:text-slate-300">
                        <span>Skor: <strong class="text-bisa text-sm">{{ number_format($pastAttempts->first()->score, 0) }}</strong> / 100</span>
                        <span>Benar: <strong>{{ $pastAttempts->first()->correct_answers }}</strong> soal</span>
                        <span class="text-slate-400">{{ $pastAttempts->first()->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @endif

            {{-- Start action --}}
            <div class="flex flex-col sm:flex-row items-center gap-3 pt-5 border-t border-slate-100 dark:border-white/10">
                <a href="{{ route('quizzes.index') }}" class="w-full sm:w-auto px-6 py-3 rounded-full border border-slate-200 dark:border-white/15 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10 text-center transition">
                    Kembali
                </a>
                <form action="{{ route('quiz.start', $quiz->id) }}" method="POST" class="w-full sm:flex-1">
                    @csrf
                    <button type="submit" class="w-full py-3.5 bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-sm rounded-full transition shadow-lg shadow-purple-600/25 flex items-center justify-center gap-2">
                        <span>{{ $existingAttempt ? 'Lanjutkan Kuis' : 'Mulai Kerjakan Kuis Sekarang' }}</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
