@extends('layouts.app')

@section('title', 'Analisis & Rasionalisasi SNBP Rapor — BISA')

@section('content')
<div class="relative overflow-hidden bg-[#FFFBF5] dark:bg-[#0B0D13] min-h-screen pb-24 transition-colors duration-200">
    {{-- Editorial Notebook Grid Background --}}
    <div class="absolute inset-0 opacity-[0.035] dark:opacity-[0.05] pointer-events-none"
         style="background-image: linear-gradient(to right, #2B2E38 1px, transparent 1px), linear-gradient(to bottom, #2B2E38 1px, transparent 1px); background-size: 36px 36px;">
    </div>

    {{-- Asymmetrical Editorial Header --}}
    <section class="relative pt-10 pb-10 border-b border-amber-200/50 dark:border-white/5">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4 animate-slide-left">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 shadow-2xs text-xs font-extrabold text-charcoal-dark dark:text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Kalkulator Rasionalisasi SNBP</span>
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-charcoal-dark dark:text-white leading-[1.08] tracking-tight">
                        Analisis Peluang
                        <span class="relative inline-block text-bisa">
                            Nilai Rapor
                            <svg class="w-full h-3 -mt-0.5 text-gold/80" viewBox="0 0 220 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 9C60 3 150 2 217 8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-xl leading-relaxed">
                        Prediksi persentase kelulusanmu pada Seleksi Nasional Berdasarkan Prestasi (SNBP) menggunakan perbandingan nilai rapor, peringkat paralel, dan akreditasi sekolah.
                    </p>
                </div>

                <div class="lg:col-span-4 hidden lg:flex justify-end animate-slide-right">
                    <div class="sticker-badge bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 rounded-[28px] p-5 flex items-center gap-4 -rotate-2 animate-bob-slow">
                        <span class="w-12 h-12 rounded-2xl bg-teal-600 text-white flex items-center justify-center text-xl shadow-md shrink-0">
                            <i class="bi bi-graph-up-arrow"></i>
                        </span>
                        <div>
                            <div class="text-xs font-black text-charcoal-dark dark:text-white">Estimasi Peluang</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Simpan &amp; bandingkan riwayat jurusan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-10 relative z-10 space-y-8">

        {{-- Latest Analysis Result (if just submitted) --}}
        @if(session('analysis_result'))
            @php $res = session('analysis_result'); @endphp
            <div class="bg-charcoal-dark dark:bg-[#161922] text-white rounded-[32px] p-6 sm:p-8 border border-emerald-500/40 shadow-xl animate-scale-in">
                <div class="flex items-center justify-between pb-4 border-b border-white/15 mb-5">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-400">Hasil Analisis Peluang SNBP</span>
                    <span class="text-xs text-slate-400">Baru Saja Dihitung</span>
                </div>
                <div class="grid sm:grid-cols-12 gap-6 items-center">
                    <div class="sm:col-span-4 text-center p-5 bg-white/10 rounded-2xl border border-white/10">
                        <div class="text-4xl sm:text-5xl font-black text-bisa">{{ $res->chance_percentage }}%</div>
                        <span class="text-xs font-bold text-slate-200 mt-1 block">Estimasi Peluang Lolos</span>
                    </div>
                    <div class="sm:col-span-8 space-y-2">
                        <div class="text-lg font-black">
                            {{ $res->target_major }} • {{ $res->target_ptn }}
                        </div>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            {{ $res->recommendation_text }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Input Form --}}
        <div class="bg-white dark:bg-[#161922] rounded-[32px] p-6 sm:p-8 border border-charcoal/10 dark:border-white/10 shadow-sm animate-fade-in-up">
            <h2 class="text-base font-black text-charcoal-dark dark:text-white mb-6 flex items-center gap-2">
                <i class="bi bi-calculator-fill text-bisa"></i>
                <span>Masukkan Data Nilai &amp; Pilihan Jurusan</span>
            </h2>

            <form action="{{ route('snbp.calculate') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label for="target_ptn" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Target PTN <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="target_ptn"
                               id="target_ptn"
                               required
                               value="{{ old('target_ptn', $user->target_ptn) }}"
                               placeholder="Contoh: Universitas Indonesia (UI)"
                               class="w-full px-4 py-3 rounded-2xl border border-charcoal/15 dark:border-white/10 bg-[#FFFBF5] dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20">
                    </div>

                    <div>
                        <label for="target_major" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Target Program Studi / Jurusan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="target_major"
                               id="target_major"
                               required
                               value="{{ old('target_major', $user->target_major) }}"
                               placeholder="Contoh: Pendidikan Dokter"
                               class="w-full px-4 py-3 rounded-2xl border border-charcoal/15 dark:border-white/10 bg-[#FFFBF5] dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20">
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-6">
                    <div>
                        <label for="avg_report_score" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Rata-Rata Rapor Sem 1-5 <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               step="0.01"
                               min="70"
                               max="100"
                               name="avg_report_score"
                               id="avg_report_score"
                               required
                               value="{{ old('avg_report_score', '88.50') }}"
                               placeholder="Contoh: 88.50"
                               class="w-full px-4 py-3 rounded-2xl border border-charcoal/15 dark:border-white/10 bg-[#FFFBF5] dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20">
                    </div>

                    <div>
                        <label for="school_accreditation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Akreditasi Sekolah <span class="text-danger">*</span>
                        </label>
                        <select name="school_accreditation"
                                id="school_accreditation"
                                class="w-full px-4 py-3 rounded-2xl border border-charcoal/15 dark:border-white/10 bg-[#FFFBF5] dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20">
                            <option value="A">Akreditasi A (Kuota 40%)</option>
                            <option value="B">Akreditasi B (Kuota 25%)</option>
                            <option value="C">Akreditasi C (Kuota 5%)</option>
                        </select>
                    </div>

                    <div>
                        <label for="rank_in_class" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Peringkat Paralel <span class="text-slate-400 lowercase text-[10px]">(opsional)</span>
                        </label>
                        <input type="number"
                               name="rank_in_class"
                               id="rank_in_class"
                               placeholder="Contoh: 5"
                               class="w-full px-4 py-3 rounded-2xl border border-charcoal/15 dark:border-white/10 bg-[#FFFBF5] dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-4 bg-bisa hover:bg-bisa-dark text-white font-extrabold text-sm rounded-full shadow-lg shadow-bisa/25 transition flex items-center justify-center gap-2">
                    <i class="bi bi-cpu-fill"></i>
                    <span>Hitung Rasionalisasi Peluang SNBP Sekarang</span>
                </button>
            </form>
        </div>

        {{-- Previous Analyses History --}}
        @if($analyses->isNotEmpty())
            <div class="bg-white dark:bg-[#161922] rounded-[32px] p-6 sm:p-8 border border-charcoal/10 dark:border-white/10 shadow-xs">
                <h3 class="text-sm font-black text-charcoal-dark dark:text-white mb-4 flex items-center gap-2">
                    <i class="bi bi-clock-history text-bisa"></i>
                    <span>Riwayat Analisis Tersimpan</span>
                </h3>

                <div class="space-y-3">
                    @foreach($analyses as $item)
                        <div class="p-4 rounded-2xl bg-[#FFFBF5] dark:bg-white/5 border border-charcoal/10 dark:border-white/5 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <div class="font-extrabold text-xs sm:text-sm text-charcoal-dark dark:text-white">
                                    {{ $item->target_major }} — {{ $item->target_ptn }}
                                </div>
                                <span class="text-[11px] text-slate-400">Nilai Rapor: {{ number_format($item->avg_report_score, 1) }} • {{ $item->created_at->format('d M Y') }}</span>
                            </div>
                            <span class="px-3.5 py-1 rounded-full text-xs font-black
                                {{ $item->chance_percentage >= 70 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300' }}
                            ">
                                Peluang {{ $item->chance_percentage }}%
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
