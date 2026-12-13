@extends('layouts.admin')

@section('title', 'Kelola Kuis & Tryout (Waktu) — BISA')
@section('page_title', 'Kuis & Tryout Berwaktu')

@section('content')
<div class="space-y-6 animate-fade-in-up" x-data="{ search: '', typeFilter: 'all' }">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Kelola Kuis & Tryout Berwaktu</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Konfigurasi durasi pengerjaan (menit), passing grade, dan paket soal ujian.</p>
        </div>

        <a href="{{ route('admin.quizzes.create') }}"
           class="px-4 py-2.5 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-xl transition shadow-md shadow-bisa/20 inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="bi bi-plus-lg"></i>
            <span>Buat Kuis / Tryout Baru</span>
        </a>
    </div>

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-[#161922] p-4 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="relative flex-1 min-w-[220px] max-w-sm">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input x-model="search" type="text" placeholder="Cari judul paket kuis atau tryout..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
        </div>

        <div class="flex items-center gap-1 bg-slate-100 dark:bg-white/5 p-1 rounded-xl text-xs font-bold">
            <button @click="typeFilter = 'all'" type="button"
                    :class="typeFilter === 'all' ? 'bg-white dark:bg-[#1E222D] text-charcoal-dark dark:text-white shadow-xs' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Semua</button>
            <button @click="typeFilter = 'quiz'" type="button"
                    :class="typeFilter === 'quiz' ? 'bg-white dark:bg-[#1E222D] text-purple-600 dark:text-purple-400 shadow-xs' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Kuis</button>
            <button @click="typeFilter = 'tryout'" type="button"
                    :class="typeFilter === 'tryout' ? 'bg-white dark:bg-[#1E222D] text-emerald-600 dark:text-emerald-400 shadow-xs' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Tryout</button>
        </div>
    </div>

    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 border-b border-slate-200/80 dark:border-white/10 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="p-4">Judul Paket</th>
                        <th class="p-4">Tipe</th>
                        <th class="p-4">Kategori / Subtes</th>
                        <th class="p-4 text-center">Durasi Timer</th>
                        <th class="p-4 text-center">Soal</th>
                        <th class="p-4 text-center">Passing</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse($quizzes as $q)
                        <tr x-show="(typeFilter === 'all' || typeFilter === '{{ $q->type }}') && (!search || {{ Js::from(strtolower($q->title . ' ' . ($q->subject->name ?? ''))) }}.includes(search.toLowerCase()))"
                            class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4">
                                <span class="font-extrabold text-charcoal-dark dark:text-white text-sm">{{ $q->title }}</span>
                                <div class="text-[10px] text-slate-400 mt-0.5 max-w-xs truncate">{{ $q->description }}</div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $q->type === 'tryout' ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300' : 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300' }}">
                                    {{ $q->type }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-charcoal-dark dark:text-slate-200">{{ $q->category ? $q->category->name : 'Semua Kategori' }}</span>
                                @if($q->subject)
                                    <div class="text-[10px] text-slate-400">{{ $q->subject->name }}</div>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-flex items-center gap-1 font-black text-xs text-purple-700 dark:text-purple-300 px-2.5 py-1 bg-purple-50 dark:bg-purple-950/40 rounded-lg">
                                    <i class="bi bi-stopwatch"></i>
                                    {{ $q->duration_minutes }} Menit
                                </span>
                            </td>
                            <td class="p-4 text-center font-bold text-charcoal-dark dark:text-white">{{ $q->questions_count }}</td>
                            <td class="p-4 text-center font-bold text-bisa">{{ $q->pass_percentage }}%</td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $q->is_active ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300' : 'bg-slate-100 dark:bg-white/10 text-slate-400' }}">
                                    {{ $q->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.quizzes.edit', $q->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-bisa-50 dark:bg-bisa-950/40 text-bisa font-bold hover:bg-bisa hover:text-white transition">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.quizzes.destroy', $q->id) }}" method="POST" class="inline"
                                      onsubmit="return confirmDeleteForm(event, 'Hapus Paket Kuis?', 'Yakin ingin menghapus paket {{ addslashes($q->title) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 font-bold hover:bg-rose-600 hover:text-white transition">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-slate-400">Belum ada paket kuis dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quizzes->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-white/10">
                {{ $quizzes->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
