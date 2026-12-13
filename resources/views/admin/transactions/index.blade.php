@extends('layouts.admin')

@section('title', 'Transaksi & Pendapatan Premium — Admin BISA')
@section('page_title', 'Transaksi & Premium')

@section('content')
<div class="space-y-6 animate-fade-in-up" x-data="{ search: '' }">
    <div>
        <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Kelola Transaksi & Paket Premium</h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Pantau pembayaran langganan siswa, total pendapatan, dan riwayat aktivasi VIP.</p>
    </div>

    {{-- Revenue summary --}}
    <div class="grid sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-[#161922] p-5 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs">
            <span class="text-slate-400 text-[11px] font-bold uppercase tracking-wider">Total Pendapatan</span>
            <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <span class="text-[10px] text-slate-400">Akumulasi transaksi sukses</span>
        </div>

        <div class="bg-white dark:bg-[#161922] p-5 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs">
            <span class="text-slate-400 text-[11px] font-bold uppercase tracking-wider">Transaksi Berhasil</span>
            <div class="text-2xl font-black text-charcoal-dark dark:text-white mt-1">
                {{ number_format($successCount) }}
            </div>
            <span class="text-[10px] text-slate-400">Paket siswa aktif</span>
        </div>

        <div class="bg-white dark:bg-[#161922] p-5 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs">
            <span class="text-slate-400 text-[11px] font-bold uppercase tracking-wider">Status Gateway</span>
            <div class="text-2xl font-black text-bisa mt-1">
                Aktif (QRIS & VA)
            </div>
            <span class="text-[10px] text-slate-400">Konfirmasi otomatis</span>
        </div>
    </div>

    <div class="bg-white dark:bg-[#161922] p-4 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs">
        <div class="relative max-w-sm">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input x-model="search" type="text" placeholder="Cari nama siswa, paket, atau metode..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 text-slate-500 dark:text-slate-400 font-extrabold uppercase tracking-wider text-[11px] border-b border-slate-200/80 dark:border-white/10">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Siswa</th>
                        <th class="p-4">Paket Berlangganan</th>
                        <th class="p-4">Nominal</th>
                        <th class="p-4">Metode</th>
                        <th class="p-4">Waktu</th>
                        <th class="p-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5 font-medium">
                    @forelse($transactions as $t)
                        <tr x-show="!search || {{ Js::from(strtolower(($t->user?->name ?? '') . ' ' . $t->plan_name . ' ' . $t->payment_method)) }}.includes(search.toLowerCase())"
                            class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4 text-slate-400 font-mono">#TRX-{{ $t->id }}</td>
                            <td class="p-4 font-bold text-charcoal-dark dark:text-white">
                                {{ $t->user?->name ?? 'User' }}
                                <div class="text-[10px] text-slate-400 font-normal">{{ $t->user?->email }}</div>
                            </td>
                            <td class="p-4 font-semibold text-charcoal-dark dark:text-slate-200">{{ $t->plan_name }}</td>
                            <td class="p-4 font-black text-emerald-600 dark:text-emerald-400">
                                Rp {{ number_format($t->amount, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-slate-500 dark:text-slate-400">{{ $t->payment_method }}</td>
                            <td class="p-4 text-slate-400 whitespace-nowrap">{{ $t->created_at->format('d M Y, H:i') }}</td>
                            <td class="p-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300">
                                    Sukses
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-slate-400">Belum ada data transaksi langganan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-white/10">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
