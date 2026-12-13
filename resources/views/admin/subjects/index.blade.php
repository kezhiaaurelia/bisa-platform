@extends('layouts.admin')

@section('title', 'Kelola Mata Pelajaran / Subtes — BISA')
@section('page_title', 'Mata Pelajaran & Subtes')

@section('content')
<div class="space-y-6 animate-fade-in-up" x-data="{ search: '' }">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Mata Pelajaran & Subtes</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Kelola subtes di bawah setiap kategori secara dinamis dari database.</p>
        </div>

        <a href="{{ route('admin.subjects.create') }}"
           class="px-4 py-2.5 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-xl transition shadow-md shadow-bisa/20 inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Subtes / Mapel</span>
        </a>
    </div>

    {{-- Filter & Live Search --}}
    <div class="bg-white dark:bg-[#161922] p-4 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
            <a href="{{ route('admin.subjects.index') }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition shrink-0 {{ !$categoryId ? 'bg-charcoal-dark dark:bg-bisa text-white' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-white/10' }}">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('admin.subjects.index', ['category_id' => $cat->id]) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition shrink-0 {{ $categoryId == $cat->id ? 'bg-bisa text-white shadow-xs' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-white/10' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <div class="relative w-full sm:w-64">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input x-model="search" type="text" placeholder="Cari nama mapel..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
        </div>
    </div>

    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 border-b border-slate-200/80 dark:border-white/10 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="p-4">Mata Pelajaran / Subtes</th>
                        <th class="p-4">Kategori Induk</th>
                        <th class="p-4 text-center">Soal</th>
                        <th class="p-4 text-center">Modul</th>
                        <th class="p-4 text-center">Level Map</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse($subjects as $subj)
                        <tr x-show="!search || '{{ strtolower($subj->name . ' ' . ($subj->category->name ?? '')) }}'.includes(search.toLowerCase())"
                            class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4">
                                <span class="font-extrabold text-charcoal-dark dark:text-white text-sm">{{ $subj->name }}</span>
                                <div class="text-[11px] text-slate-400 mt-0.5 truncate max-w-xs">{{ $subj->description }}</div>
                            </td>
                            <td class="p-4 font-bold text-slate-600 dark:text-slate-300">
                                {{ $subj->category ? $subj->category->name : '—' }}
                            </td>
                            <td class="p-4 text-center font-black text-bisa">{{ $subj->questions_count }}</td>
                            <td class="p-4 text-center font-bold text-blue-600 dark:text-blue-400">{{ $subj->modules_count }}</td>
                            <td class="p-4 text-center font-bold text-purple-600 dark:text-purple-400">{{ $subj->learning_levels_count }}</td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $subj->is_active ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300' : 'bg-slate-100 dark:bg-white/10 text-slate-400' }}">
                                    {{ $subj->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.subjects.edit', $subj->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-bisa-50 dark:bg-bisa-950/40 text-bisa font-bold hover:bg-bisa hover:text-white transition">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.subjects.destroy', $subj->id) }}" method="POST" class="inline"
                                      onsubmit="return confirmDeleteForm(event, 'Hapus Mata Pelajaran?', 'Yakin ingin menghapus {{ addslashes($subj->name) }}?')">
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
                            <td colspan="7" class="p-10 text-center text-slate-400">Belum ada mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subjects->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-white/10">
                {{ $subjects->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
