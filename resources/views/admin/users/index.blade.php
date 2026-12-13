@extends('layouts.admin')

@section('title', 'Kelola User Siswa — BISA')
@section('page_title', 'Kelola User Siswa')

@section('content')
<div class="space-y-6 animate-fade-in-up">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Data Pengguna Siswa</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Daftar akun siswa terdaftar, aktivitas pengerjaan, serta pengelolaan akses VIP.</p>
        </div>
    </div>

    {{-- Search & Status Filter Form --}}
    <div class="bg-white dark:bg-[#161922] p-4 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-3 text-xs">
            <div class="relative flex-1 min-w-[220px] max-w-sm">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau target PTN..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
            </div>

            <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1E222D] text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                <option value="">-- Semua Paket --</option>
                <option value="premium" {{ request('status') === 'premium' ? 'selected' : '' }}>VIP Premium</option>
                <option value="free" {{ request('status') === 'free' ? 'selected' : '' }}>Reguler (Gratis)</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-bisa hover:bg-bisa-dark text-white font-bold rounded-xl transition">Cari</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-rose-500 font-bold hover:underline">Reset</a>
            @endif
        </form>
    </div>

    {{-- Users Table --}}
    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 border-b border-slate-200/80 dark:border-white/10 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="p-4">Nama Siswa</th>
                        <th class="p-4">Email & Target</th>
                        <th class="p-4">Terdaftar</th>
                        <th class="p-4">Terakhir Login</th>
                        <th class="p-4 text-center">Latihan</th>
                        <th class="p-4 text-center">Kuis</th>
                        <th class="p-4 text-center">Paket</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-bisa-100 dark:bg-bisa-900/40 text-bisa font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-bold text-charcoal-dark dark:text-white">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="font-mono text-slate-600 dark:text-slate-300">{{ $user->email }}</div>
                                @if($user->target_ptn)
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $user->target_ptn }}</div>
                                @endif
                            </td>
                            <td class="p-4 text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="p-4 text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Belum pernah' }}
                            </td>
                            <td class="p-4 text-center font-bold text-blue-600 dark:text-blue-400">{{ $user->practice_count }}</td>
                            <td class="p-4 text-center font-bold text-purple-600 dark:text-purple-400">{{ $user->quiz_count }}</td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $user->is_premium ? 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-700/40' : 'bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300' }}">
                                    {{ $user->is_premium ? 'VIP Premium' : 'Reguler' }}
                                </span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-1.5">
                                <form action="{{ route('admin.users.togglePremium', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ $user->is_premium ? 'bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300 hover:bg-slate-200' : 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 hover:bg-amber-500 hover:text-white' }}">
                                        {{ $user->is_premium ? 'Set Reguler' : 'Aktifkan VIP' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.resetPassword', $user->id) }}" method="POST" class="inline"
                                      onsubmit="return confirmDeleteForm(event, 'Reset Password Siswa?', 'Password {{ addslashes($user->name) }} akan direset ke sandi sementara (bisa12345).')">
                                    @csrf
                                    <button type="submit"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 font-bold text-[11px] hover:bg-rose-600 hover:text-white transition">
                                        Reset Sandi
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-slate-400">Tidak ada data siswa yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-white/10">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
