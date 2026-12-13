@extends('layouts.admin')

@section('title', 'Kelola Kelas Live — Admin BISA')
@section('page_title', 'Kelola Kelas Live')

@section('content')
<div class="space-y-6 animate-fade-in-up" x-data="{ search: '' }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Kelola Sesi Kelas Live</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Buat jadwal bimbingan interaktif, tentor, tautan meeting, dan arsip rekaman.</p>
        </div>
        <a href="{{ route('admin.live-classes.create') }}"
           class="px-4 py-2.5 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-xl shadow-md shadow-bisa/20 transition inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="bi bi-plus-lg"></i>
            <span>Jadwalkan Kelas Baru</span>
        </a>
    </div>

    <div class="bg-white dark:bg-[#161922] p-4 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs">
        <div class="relative max-w-sm">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input x-model="search" type="text" placeholder="Cari topik kelas atau nama tentor..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
        </div>
    </div>

    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 text-slate-500 dark:text-slate-400 font-extrabold uppercase tracking-wider text-[11px] border-b border-slate-200/80 dark:border-white/10">
                    <tr>
                        <th class="p-4">Topik Sesi</th>
                        <th class="p-4">Tentor Pengajar</th>
                        <th class="p-4">Jadwal Sesi</th>
                        <th class="p-4 text-center">Pendaftar</th>
                        <th class="p-4">Link Meet</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse($classes as $c)
                        <tr x-show="!search || {{ Js::from(strtolower($c->title . ' ' . $c->instructor_name)) }}.includes(search.toLowerCase())"
                            class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4 font-bold text-charcoal-dark dark:text-white">
                                {{ $c->title }}
                                <span class="block text-[10px] font-bold text-purple-600 dark:text-purple-400 uppercase mt-0.5">{{ $c->category_slug }}</span>
                            </td>
                            <td class="p-4 font-semibold text-bisa">
                                {{ $c->instructor_name }}
                            </td>
                            <td class="p-4 text-slate-500 dark:text-slate-400">
                                {{ $c->scheduled_at->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="p-4 text-center font-black text-charcoal-dark dark:text-white">
                                {{ $c->registrations_count }} Siswa
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                @if($c->meet_url)
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ $c->meet_url }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline font-bold">Buka ↗</a>
                                        <button type="button"
                                                @click="navigator.clipboard.writeText('{{ $c->meet_url }}'); $dispatch('admin-toast', { message: 'Link meeting disalin ke clipboard!' })"
                                                title="Salin Link"
                                                class="p-1 rounded-md bg-slate-100 dark:bg-white/10 text-slate-500 hover:text-bisa transition">
                                            <i class="bi bi-copy text-[11px]"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.live-classes.destroy', $c->id) }}" method="POST" class="inline"
                                      onsubmit="return confirmDeleteForm(event, 'Hapus Kelas Live?', 'Hapus jadwal kelas {{ addslashes($c->title) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 font-bold text-[11px] hover:bg-rose-600 hover:text-white transition">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-slate-400">Belum ada sesi kelas live yang dijadwalkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($classes->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-white/10">
                {{ $classes->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
