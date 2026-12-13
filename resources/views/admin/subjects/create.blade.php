@extends('layouts.admin')

@section('title', 'Tambah Mata Pelajaran — BISA')
@section('page_title', 'Tambah Mata Pelajaran')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in-up" x-data="{ name: '{{ old('name') }}' }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Tambah Subtes / Mata Pelajaran</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tambahkan subtes baru ke dalam kategori pilihan.</p>
        </div>
        <a href="{{ route('admin.subjects.index') }}" class="text-xs font-bold text-slate-500 hover:text-bisa inline-flex items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-[#161922] rounded-2xl p-6 sm:p-8 border border-slate-200/80 dark:border-white/10 shadow-xs">
        <form action="{{ route('admin.subjects.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="category_id" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Pilih Kategori Induk</label>
                <select id="category_id" name="category_id" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nama Subtes / Mapel</label>
                <input id="name" type="text" name="name" x-model="name" required
                       placeholder="Contoh: Penalaran Kuantitatif, Kimia Organik"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                <div class="text-[11px] text-slate-400 mt-1 font-mono">
                    Pratinjau slug: <span class="text-bisa font-bold" x-text="name.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || '-'"></span>
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Deskripsi Singkat</label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Ruang lingkup materi yang diujikan dalam subtes ini..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="order" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Urutan (Order)</label>
                <input id="order" type="number" name="order" value="{{ old('order', 1) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
            </div>

            <div class="pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer select-none text-xs font-semibold text-slate-700 dark:text-slate-300">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-bisa rounded border-slate-300 focus:ring-bisa">
                    <span>Aktifkan mata pelajaran ini</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-white/10 flex justify-end gap-3">
                <a href="{{ route('admin.subjects.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-bisa hover:bg-bisa-dark text-white text-xs font-bold transition shadow-md shadow-bisa/20">
                    Simpan Mata Pelajaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
