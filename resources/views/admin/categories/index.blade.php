@extends('layouts.admin')

@section('title', 'Kelola Kategori Persiapan — BISA')
@section('page_title', 'Kelola Kategori')

@section('content')
<div class="space-y-6 animate-fade-in-up" x-data="{ search: '', statusFilter: 'all' }">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Kategori Persiapan</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Kelola jenis persiapan tes (TKA, SNBT, UTBK, dan jalur lainnya) secara dinamis.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="px-4 py-2.5 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-xl transition shadow-md shadow-bisa/20 inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Kategori</span>
        </a>
    </div>

    {{-- Interactive JS Filter Bar --}}
    <div class="bg-white dark:bg-[#161922] p-4 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="relative flex-1 min-w-[220px] max-w-sm">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input x-model="search" type="text" placeholder="Cari nama atau slug kategori..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
        </div>

        <div class="flex items-center gap-1 bg-slate-100 dark:bg-white/5 p-1 rounded-xl text-xs font-bold">
            <button @click="statusFilter = 'all'" type="button"
                    :class="statusFilter === 'all' ? 'bg-white dark:bg-[#1E222D] text-charcoal-dark dark:text-white shadow-xs' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Semua</button>
            <button @click="statusFilter = 'active'" type="button"
                    :class="statusFilter === 'active' ? 'bg-white dark:bg-[#1E222D] text-emerald-600 dark:text-emerald-400 shadow-xs' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Aktif</button>
            <button @click="statusFilter = 'inactive'" type="button"
                    :class="statusFilter === 'inactive' ? 'bg-white dark:bg-[#1E222D] text-slate-600 dark:text-slate-300 shadow-xs' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Nonaktif</button>
        </div>
    </div>

    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 border-b border-slate-200/80 dark:border-white/10 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Slug</th>
                        <th class="p-4">Deskripsi</th>
                        <th class="p-4 text-center">Jumlah Subtes</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse($categories as $cat)
                        @php $rowStatus = $cat->is_active ? 'active' : 'inactive'; @endphp
                        <tr x-show="(statusFilter === 'all' || statusFilter === '{{ $rowStatus }}') && (!search || '{{ strtolower($cat->name . ' ' . $cat->slug) }}'.includes(search.toLowerCase()))"
                            class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4">
                                <span class="font-extrabold text-charcoal-dark dark:text-white text-sm">{{ $cat->name }}</span>
                            </td>
                            <td class="p-4 font-mono text-slate-500 dark:text-slate-400">{{ $cat->slug }}</td>
                            <td class="p-4 text-slate-600 dark:text-slate-300 max-w-xs truncate">{{ $cat->description }}</td>
                            <td class="p-4 text-center font-black text-bisa">{{ $cat->subjects_count }}</td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $cat->is_active ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300' : 'bg-slate-100 dark:bg-white/10 text-slate-400' }}">
                                    {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.categories.edit', $cat->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-bisa-50 dark:bg-bisa-950/40 text-bisa font-bold hover:bg-bisa hover:text-white transition">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline"
                                      onsubmit="return confirmDeleteForm(event, 'Hapus Kategori?', 'Hapus kategori {{ addslashes($cat->name) }} beserta seluruh subtes di dalamnya?')">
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
                            <td colspan="6" class="p-10 text-center text-slate-400">Belum ada kategori tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
