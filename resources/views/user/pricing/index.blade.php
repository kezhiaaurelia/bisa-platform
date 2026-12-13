@extends('layouts.app')

@section('title', 'Paket Belajar & Keanggotaan Premium — BISA')

@section('content')
<div class="relative overflow-hidden bg-[#FFFBF5] dark:bg-[#0B0D13] min-h-screen py-14 pb-24 transition-colors duration-200">
    {{-- Editorial Notebook Grid Background --}}
    <div class="absolute inset-0 opacity-[0.035] dark:opacity-[0.05] pointer-events-none"
         style="background-image: linear-gradient(to right, #2B2E38 1px, transparent 1px), linear-gradient(to bottom, #2B2E38 1px, transparent 1px); background-size: 36px 36px;">
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- Editorial Heading --}}
        <div class="grid lg:grid-cols-12 gap-8 items-center mb-14">
            <div class="lg:col-span-8 space-y-4 animate-slide-left">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 shadow-2xs text-xs font-extrabold text-charcoal-dark dark:text-slate-200">
                    <i class="bi bi-star-fill text-gold"></i>
                    <span>Investasi Masa Depan Akademikmu</span>
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-charcoal-dark dark:text-white leading-[1.08] tracking-tight">
                    Pilih Paket Belajar
                    <span class="relative inline-block text-bisa">
                        Pejuang PTN
                        <svg class="w-full h-3 -mt-0.5 text-gold/80" viewBox="0 0 240 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M3 9C65 3 165 2 237 8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                        </svg>
                    </span>
                </h1>

                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                    Biaya terjangkau untuk seluruh pelajar SMA/SMK se-Indonesia. Buka akses penuh peta level lanjutan, tryout nasional IRT, kelas live, dan KakAI 24/7.
                </p>
            </div>

            <div class="lg:col-span-4 hidden lg:flex justify-end animate-slide-right">
                <div class="sticker-badge bg-charcoal-dark dark:bg-[#161922] text-white border border-white/10 rounded-[28px] p-5 flex items-center gap-4 rotate-2 animate-bob-slow">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="BISA VIP" class="w-12 h-12 rounded-2xl bg-white p-1 object-contain shrink-0">
                    <div>
                        <div class="text-xs font-black text-amber-300">Aktivasi Instan</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Langsung aktif setelah checkout berhasil.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pricing Cards Grid (Editorial Light vs Dark Contrast) --}}
        <div class="grid md:grid-cols-12 gap-8 items-stretch animate-fade-in-up">

            {{-- 1. Free Tier (5 cols) --}}
            <div class="md:col-span-5 bg-white dark:bg-[#161922] rounded-[32px] p-8 border border-charcoal/10 dark:border-white/10 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300">
                        Akses Siswa
                    </span>
                    <h3 class="text-2xl font-black text-charcoal-dark dark:text-white mt-3 mb-1">Paket Gratis</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">Mulai pemahaman dasar tanpa biaya sepeser pun.</p>

                    <div class="text-3xl font-black text-charcoal-dark dark:text-white mb-6">
                        Rp 0 <span class="text-xs font-normal text-slate-400">/ selamanya</span>
                    </div>

                    <div class="space-y-3 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-check-circle-fill text-emerald-500"></i>
                            <span>Akses Peta Belajar Level 1 - 3</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-check-circle-fill text-emerald-500"></i>
                            <span>Mode Latihan 100+ Soal Dasar</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-check-circle-fill text-emerald-500"></i>
                            <span>Kuis Berwaktu Subtes TPS</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-slate-400">
                            <i class="bi bi-x-circle text-slate-300 dark:text-slate-600"></i>
                            <span>Tryout Akbar IRT Nasional Berkala</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-slate-400">
                            <i class="bi bi-x-circle text-slate-300 dark:text-slate-600"></i>
                            <span>Akses Sesi Bimbingan Kelas Live</span>
                        </div>
                    </div>
                </div>

                <div class="pt-8 mt-6 border-t border-slate-100 dark:border-white/10">
                    <a href="{{ route('dashboard') }}" class="w-full py-3 bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/15 text-charcoal-dark dark:text-white font-bold text-xs rounded-full transition flex items-center justify-center">
                        Sudah Aktif di Akunmu
                    </a>
                </div>
            </div>

            {{-- 2. Premium Pejuang PTN (Featured 7 cols, Editorial Charcoal Spotlight) --}}
            <div class="md:col-span-7 bg-charcoal-dark dark:bg-[#161922] text-white rounded-[32px] p-8 sm:p-10 border-2 border-bisa shadow-2xl relative flex flex-col justify-between">
                <div class="absolute -top-3.5 right-6 px-4 py-1 bg-bisa text-white rounded-full text-[10px] font-black uppercase tracking-wider shadow-md flex items-center gap-1.5">
                    <i class="bi bi-fire"></i> Paling Direkomendasikan
                </div>

                <div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-bisa/20 text-bisa-300 border border-bisa/30">
                        Full Access VIP
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-black mt-3 mb-1">Pejuang PTN Premium</h3>
                    <p class="text-xs text-slate-300 mb-6">Persiapan intensif tembus prodi impian pilihan ke-1.</p>

                    <div class="text-4xl font-black text-bisa mb-6">
                        Rp 49.000 <span class="text-xs font-normal text-slate-400">/ 3 bulan akses</span>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3.5 text-xs text-slate-200 font-medium">
                        <div class="flex items-start gap-2.5">
                            <i class="bi bi-check-circle-fill text-bisa text-sm mt-0.5"></i>
                            <span>Seluruh Peta Belajar Level (Dasar s.d HOTS)</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="bi bi-check-circle-fill text-bisa text-sm mt-0.5"></i>
                            <span>Akses Seluruh Event Tryout Nasional IRT</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="bi bi-check-circle-fill text-bisa text-sm mt-0.5"></i>
                            <span>Konsultasi KakAI Tutor AI 24/7 Tanpa Batas</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="bi bi-check-circle-fill text-bisa text-sm mt-0.5"></i>
                            <span>Ikuti Seluruh Kelas Live &amp; Arsip Rekaman</span>
                        </div>
                        <div class="flex items-start gap-2.5 sm:col-span-2">
                            <i class="bi bi-check-circle-fill text-bisa text-sm mt-0.5"></i>
                            <span>Akses Penuh Modul Rumus Cepat &amp; Ringkasan Bab</span>
                        </div>
                    </div>
                </div>

                {{-- Checkout Form --}}
                <div class="pt-8 mt-6 border-t border-white/10">
                    <form action="{{ route('pricing.checkout') }}" method="POST">
                        @csrf
                        <input type="hidden" name="plan_name" value="Pejuang PTN Premium (3 Bulan)">
                        <input type="hidden" name="amount" value="49000">
                        <input type="hidden" name="payment_method" value="QRIS / Instant">

                        <button type="submit"
                                class="w-full py-4 bg-bisa hover:bg-bisa-dark text-white font-extrabold text-sm rounded-full shadow-lg shadow-bisa/30 transition flex items-center justify-center gap-2">
                            <i class="bi bi-lightning-charge-fill"></i>
                            <span>Aktifkan Paket Premium Sekarang</span>
                        </button>
                    </form>
                    <span class="text-[11px] text-slate-400 text-center block mt-2.5">Aktivasi otomatis instan dalam hitungan detik</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
