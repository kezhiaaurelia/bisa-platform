@extends('layouts.admin')

@section('title', 'Kelola Event Tryout Akbar — Admin BISA')
@section('page_title', 'Event Tryout Nasional')

@section('content')
<div class="space-y-6 animate-fade-in-up" x-data="{ search: '', typeFilter: 'all' }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Kelola Event Tryout Nasional</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Buat jadwal event simulasi, atur durasi, status gratis/premium, dan rilis pembahasan.</p>
        </div>
        <a href="{{ route('admin.tryout-events.create') }}"
           class="px-4 py-2.5 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-xl shadow-md shadow-bisa/20 transition inline-flex items-center gap-2 self-start sm:self-auto">
            <i class="bi bi-plus-lg"></i>
            <span>Buat Event Tryout Baru</span>
        </a>
    </div>

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-[#161922] p-4 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="relative flex-1 min-w-[220px] max-w-sm">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input x-model="search" type="text" placeholder="Cari nama event tryout..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
        </div>

        <div class="flex items-center gap-1 bg-slate-100 dark:bg-white/5 p-1 rounded-xl text-xs font-bold">
            @foreach(['all' => 'Semua', 'snbt' => 'SNBT', 'utbk' => 'UTBK', 'tka' => 'TKA', 'mandiri' => 'Mandiri'] as $k => $lbl)
                <button @click="typeFilter = '{{ $k }}'" type="button"
                        :class="typeFilter === '{{ $k }}' ? 'bg-white dark:bg-[#1E222D] text-charcoal-dark dark:text-white shadow-xs' : 'text-slate-500'"
                        class="px-3 py-1.5 rounded-lg transition">{{ $lbl }}</button>
            @endforeach
        </div>
    </div>

    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 text-slate-500 dark:text-slate-400 font-extrabold uppercase tracking-wider text-[11px] border-b border-slate-200/80 dark:border-white/10">
                    <tr>
                        <th class="p-4">Event Tryout</th>
                        <th class="p-4">Tipe Jalur</th>
                        <th class="p-4">Jadwal Pelaksanaan</th>
                        <th class="p-4">Durasi</th>
                        <th class="p-4">Akses</th>
                        <th class="p-4">Peserta</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse($events as $ev)
                        <tr x-show="(typeFilter === 'all' || typeFilter === '{{ $ev->event_type }}') && (!search || {{ Js::from(strtolower($ev->title)) }}.includes(search.toLowerCase()))"
                            class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4 font-bold text-charcoal-dark dark:text-white">
                                {{ $ev->title }}
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-bisa-50 dark:bg-bisa-950/40 text-bisa">
                                    {{ strtoupper($ev->event_type) }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-500 dark:text-slate-400">
                                {{ $ev->start_date->format('d M') }} – {{ $ev->end_date->format('d M Y') }}
                            </td>
                            <td class="p-4 font-semibold text-charcoal-dark dark:text-white">
                                {{ $ev->duration_minutes }} Menit
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $ev->is_premium ? 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300' : 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300' }}">
                                    {{ $ev->is_premium ? 'Premium' : 'Gratis' }}
                                </span>
                            </td>
                            <td class="p-4 font-black text-charcoal-dark dark:text-white">
                                {{ $ev->registrations_count }} Siswa
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('tryouts.leaderboard', $ev->id) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/20 text-charcoal-dark dark:text-slate-200 rounded-lg text-[11px] font-bold transition">
                                    <i class="bi bi-bar-chart-line"></i> Leaderboard
                                </a>
                                <form action="{{ route('admin.tryout-events.destroy', $ev->id) }}" method="POST" class="inline"
                                      onsubmit="return confirmDeleteForm(event, 'Hapus Event Tryout?', 'Hapus event {{ addslashes($ev->title) }}?')">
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
                            <td colspan="7" class="p-10 text-center text-slate-400">Belum ada event tryout yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($events->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-white/10">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
