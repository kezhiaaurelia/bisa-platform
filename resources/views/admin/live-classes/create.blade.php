@extends('layouts.admin')

@section('title', 'Jadwalkan Kelas Live — Admin BISA')
@section('page_title', 'Jadwalkan Kelas Live')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in-up">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Jadwalkan Kelas Live Baru</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Atur topik pembelajaran, nama tentor, jadwal sesi, dan tautan meeting.</p>
        </div>
        <a href="{{ route('admin.live-classes.index') }}" class="text-xs font-bold text-slate-500 hover:text-bisa inline-flex items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-[#161922] rounded-2xl p-6 sm:p-8 border border-slate-200/80 dark:border-white/10 shadow-xs">
        <form action="{{ route('admin.live-classes.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div>
                <label class="block font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Judul Topik Sesi <span class="text-rose-500">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Bedah Soal Kuantitatif & Logika Aljabar"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Nama Tentor / Pengajar <span class="text-rose-500">*</span></label>
                    <input type="text" name="instructor_name" required placeholder="Contoh: Kak Bambang, M.Sc."
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Kategori Program <span class="text-rose-500">*</span></label>
                    <select name="category_slug"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                        <option value="snbt">SNBT 2025</option>
                        <option value="tka">TKA Mandiri</option>
                        <option value="utbk">UTBK CAT</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Jadwal Sesi Live <span class="text-rose-500">*</span></label>
                    <input type="datetime-local" name="scheduled_at" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Durasi (Menit) <span class="text-rose-500">*</span></label>
                    <input type="number" name="duration_minutes" value="90" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                </div>
            </div>

            <div>
                <label class="block font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Link Ruang Meeting (Google Meet / Zoom)</label>
                <input type="url" name="meet_url" placeholder="https://meet.google.com/..."
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
            </div>

            <div>
                <label class="block font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Deskripsi Singkat Pembahasan</label>
                <textarea name="description" rows="3" placeholder="Materi yang akan dibedah pada sesi ini..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa"></textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-white/10 flex justify-end gap-3">
                <a href="{{ route('admin.live-classes.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-bisa hover:bg-bisa-dark text-white font-bold text-xs rounded-xl shadow-md shadow-bisa/20 transition">
                    Simpan Jadwal Kelas Live
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
