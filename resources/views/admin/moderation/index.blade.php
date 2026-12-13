@extends('layouts.admin')

@section('title', 'Moderasi & Tiket Bantuan — Admin BISA')
@section('page_title', 'Moderasi & Tiket')

@section('content')
<div class="space-y-6 animate-fade-in-up" x-data="{ statusTab: 'all' }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Moderasi & Laporan Soal Siswa</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tinjau umpan balik, pertanyaan bantuan, dan koreksi butir soal dari pengguna.</p>
        </div>

        <div class="flex items-center gap-1 bg-white dark:bg-[#161922] p-1 rounded-xl border border-slate-200/80 dark:border-white/10 text-xs font-bold self-start sm:self-auto">
            <button @click="statusTab = 'all'" type="button"
                    :class="statusTab === 'all' ? 'bg-bisa text-white' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Semua</button>
            <button @click="statusTab = 'open'" type="button"
                    :class="statusTab === 'open' ? 'bg-amber-500 text-white' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Terbuka</button>
            <button @click="statusTab = 'resolved'" type="button"
                    :class="statusTab === 'resolved' ? 'bg-emerald-600 text-white' : 'text-slate-500'"
                    class="px-3 py-1.5 rounded-lg transition">Selesai</button>
        </div>
    </div>

    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 text-slate-500 dark:text-slate-400 font-extrabold uppercase tracking-wider text-[11px] border-b border-slate-200/80 dark:border-white/10">
                    <tr>
                        <th class="p-4">Siswa</th>
                        <th class="p-4">Subjek</th>
                        <th class="p-4">Pesan Kendala</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Balasan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5 font-medium">
                    @forelse($tickets as $tk)
                        <tr x-show="statusTab === 'all' || statusTab === '{{ $tk->status }}'"
                            class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4 font-bold text-charcoal-dark dark:text-white whitespace-nowrap">
                                {{ $tk->user?->name ?? 'Siswa' }}
                                <div class="text-[10px] text-slate-400 font-normal">{{ $tk->created_at->format('d M H:i') }}</div>
                            </td>
                            <td class="p-4 font-semibold text-charcoal-dark dark:text-slate-200">{{ $tk->subject }}</td>
                            <td class="p-4 text-slate-600 dark:text-slate-300 max-w-xs">{{ $tk->message }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold
                                    {{ $tk->status === 'resolved' ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300' : 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300' }}
                                ">
                                    {{ ucfirst($tk->status) }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.moderation.reply', $tk->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    <input type="text" name="admin_reply" value="{{ $tk->admin_reply }}" placeholder="Ketik balasan..." required
                                           class="px-3 py-1.5 rounded-xl border border-slate-200 dark:border-white/10 text-xs bg-slate-50 dark:bg-white/5 text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                                    <input type="hidden" name="status" value="resolved">
                                    <button type="submit" class="px-3.5 py-1.5 bg-bisa hover:bg-bisa-dark text-white rounded-xl font-bold transition">Kirim</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-slate-400">Tidak ada tiket bantuan yang masuk saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-white/10">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
