@extends('layouts.app')

@section('title', 'Kelas Live Interaktif — BISA')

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
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                        <span>Kelas Live Interaktif &amp; Arsip Rekaman</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-charcoal-dark dark:text-white leading-[1.08] tracking-tight">
                        Bimbingan Langsung
                        <span class="relative inline-block text-bisa">
                            Bersama Tentor
                            <svg class="w-full h-3 -mt-0.5 text-gold/80" viewBox="0 0 240 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 9C65 3 165 2 237 8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                        Tanya jawab langsung, kupas tuntas trik pengerjaan cepat soal HOTS, dan tonton ulang rekaman sesi kapan saja.
                    </p>

                    <div class="pt-2">
                        <a href="{{ route('pricing.index') }}" class="px-5 py-2.5 bg-bisa hover:bg-bisa-dark text-white rounded-full text-xs font-extrabold transition shadow-md shadow-bisa/20 inline-flex items-center gap-2">
                            <i class="bi bi-star-fill text-amber-200"></i>
                            <span>Akses Seluruh Kelas (Premium)</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 hidden lg:flex justify-end animate-slide-right">
                    <div class="sticker-badge bg-charcoal-dark dark:bg-[#161922] text-white border border-white/10 rounded-[28px] p-5 flex items-center gap-4 -rotate-2 animate-bob-slow">
                        <span class="w-12 h-12 rounded-2xl bg-purple-600 text-white flex items-center justify-center text-xl shadow-md shrink-0">
                            <i class="bi bi-camera-video-fill"></i>
                        </span>
                        <div>
                            <div class="text-xs font-black">Live HD &amp; Rekaman</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Diskusi dua arah langsung dengan pengajar.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 relative z-10 space-y-12 animate-fade-in-up">
        {{-- Section 1: Upcoming Live Classes --}}
        <div>
            <h2 class="text-lg font-black text-charcoal-dark dark:text-white mb-5 flex items-center gap-2">
                <i class="bi bi-broadcast text-rose-500 animate-pulse"></i>
                <span>Jadwal Sesi Mendatang</span>
            </h2>

            @if($upcomingClasses->isEmpty())
                <div class="bg-white dark:bg-[#161922] rounded-[28px] p-10 text-center border border-charcoal/10 dark:border-white/10 text-xs text-slate-400">
                    Belum ada jadwal sesi live baru minggu ini. Cek kembali segera!
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($upcomingClasses as $lc)
                        @php $isRegistered = in_array($lc->id, $registeredClassIds); @endphp
                        <div class="bg-white dark:bg-[#161922] rounded-[28px] p-6 border border-charcoal/10 dark:border-white/10 shadow-xs hover:border-bisa hover:shadow-lg transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-purple-100 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300">
                                        {{ strtoupper($lc->category_slug) }}
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-400 inline-flex items-center gap-1">
                                        <i class="bi bi-stopwatch"></i> {{ $lc->duration_minutes }} Menit
                                    </span>
                                </div>

                                <h3 class="text-base font-black text-charcoal-dark dark:text-white mb-2 leading-snug">
                                    {{ $lc->title }}
                                </h3>

                                <div class="flex items-center gap-2 text-xs text-bisa font-bold mb-3">
                                    <i class="bi bi-person-badge-fill"></i>
                                    <span>{{ $lc->instructor_name }}</span>
                                </div>

                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed mb-4">
                                    {{ $lc->description }}
                                </p>

                                <div class="p-3.5 rounded-2xl bg-[#FFFBF5] dark:bg-white/5 border border-amber-200/40 dark:border-white/5 text-[11px] text-slate-600 dark:text-slate-300 space-y-1 mb-5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-400">Hari &amp; Waktu:</span>
                                        <span class="font-bold">{{ $lc->scheduled_at->format('d M Y, H:i') }} WIB</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-400">Platform:</span>
                                        <span class="font-bold">Google Meet / Zoom HD</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                                @if(!$isRegistered)
                                    <form action="{{ route('live-classes.register', $lc->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full py-2.5 bg-bisa hover:bg-bisa-dark text-white font-extrabold text-xs rounded-full shadow-md shadow-bisa/20 transition">
                                            Daftar Kelas Ini (Gratis)
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ $lc->meet_url ?? '#' }}" target="_blank" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-full shadow-md transition flex items-center justify-center gap-2">
                                        <i class="bi bi-camera-video"></i>
                                        <span>Masuk Ruang Kelas Live</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Section 2: Recorded Live Classes --}}
        <div>
            <h2 class="text-lg font-black text-charcoal-dark dark:text-white mb-5 flex items-center gap-2">
                <i class="bi bi-play-btn-fill text-bisa"></i>
                <span>Arsip Rekaman Sesi Sebelumnya</span>
            </h2>

            @if($recordedClasses->isEmpty())
                <div class="bg-white dark:bg-[#161922] rounded-[28px] p-8 text-center border border-charcoal/10 dark:border-white/10 text-xs text-slate-400">
                    Belum ada rekaman sesi yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($recordedClasses as $rc)
                        <div class="bg-white dark:bg-[#161922] rounded-[28px] p-6 border border-charcoal/10 dark:border-white/10 shadow-xs flex flex-col justify-between">
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300">
                                    Rekaman Video
                                </span>
                                <h3 class="text-sm font-black text-charcoal-dark dark:text-white mt-2.5 mb-1">
                                    {{ $rc->title }}
                                </h3>
                                <p class="text-xs text-slate-400 mb-5">Pengajar: {{ $rc->instructor_name }}</p>
                            </div>

                            <a href="{{ $rc->recording_url }}" target="_blank" class="py-2.5 px-4 rounded-full bg-slate-100 dark:bg-white/10 hover:bg-bisa hover:text-white text-charcoal-dark dark:text-white font-bold text-xs transition flex items-center justify-center gap-2">
                                <i class="bi bi-play-circle-fill text-sm"></i>
                                <span>Tonton Rekaman Kelas</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
