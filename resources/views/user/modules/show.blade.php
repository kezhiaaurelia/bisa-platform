@extends('layouts.app')

@section('title', $module->title . ' — Modul Belajar BISA')

@section('content')
<div class="bg-slate-50 dark:bg-[#0B0D13] min-h-screen py-10 transition-colors duration-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb & Back --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400">
                <a href="{{ route('modules.index') }}" class="hover:text-bisa transition font-medium">Modul</a>
                <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                <span class="text-slate-700 dark:text-slate-300 font-semibold">{{ $module->subject ? $module->subject->name : 'Materi' }}</span>
                <i class="bi bi-chevron-right text-[10px] text-slate-400"></i>
                <span class="text-bisa font-bold line-clamp-1">{{ $module->title }}</span>
            </div>

            <a href="{{ route('modules.index') }}" class="px-4 py-1.5 rounded-full bg-white dark:bg-white/10 border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-600 dark:text-slate-200 hover:border-bisa hover:text-bisa transition inline-flex items-center gap-1.5">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Modul</span>
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/40 text-emerald-800 dark:text-emerald-300 text-xs font-bold flex items-center gap-2.5 animate-fade-in-down">
                <i class="bi bi-check-circle-fill text-base text-emerald-600 dark:text-emerald-400"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Reader Card --}}
        <div class="bg-white dark:bg-[#161922] rounded-3xl p-6 sm:p-10 md:p-12 border border-slate-200/80 dark:border-white/10 shadow-xs mb-8 animate-fade-in-up">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="px-3 py-1 bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 border border-blue-200/70 dark:border-blue-800/40 text-xs font-bold rounded-full uppercase">
                    {{ $module->subject ? $module->subject->name : 'Modul' }}
                </span>
                <span class="text-xs text-slate-400 font-medium inline-flex items-center gap-1">
                    <i class="bi bi-clock"></i> Estimasi Baca: {{ $module->reading_time_minutes }} Menit
                </span>
                @if($isCompleted)
                    <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/40 text-xs font-bold rounded-full ml-auto inline-flex items-center gap-1">
                        <i class="bi bi-check-circle-fill"></i> Sudah Selesai
                    </span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-charcoal-dark dark:text-white tracking-tight mb-8 pb-6 border-b border-slate-100 dark:border-white/10">
                {{ $module->title }}
            </h1>

            {{-- Module Body --}}
            <div class="text-slate-700 dark:text-slate-200 leading-relaxed text-[15px] space-y-4">
                {!! nl2br(e($module->content)) !!}
            </div>

            {{-- Completion Action --}}
            <div class="mt-12 pt-8 border-t border-slate-100 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-slate-500 dark:text-slate-400">
                    @if($isCompleted)
                        <span>Anda telah menyelesaikan modul ini.</span>
                    @else
                        <span>Sudah selesai membaca dan memahami materinya?</span>
                    @endif
                </div>

                @if(! $isCompleted)
                    <form action="{{ route('module.complete', $module->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-6 py-3 bg-success hover:bg-emerald-700 text-white text-xs font-bold rounded-full transition shadow-md shadow-success/20 flex items-center gap-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Tandai Modul Selesai</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('map.show') }}" class="px-6 py-3 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-full transition shadow-sm shadow-bisa/20 flex items-center gap-2">
                        <i class="bi bi-map-fill"></i>
                        <span>Lanjut ke Tantangan di Map</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
