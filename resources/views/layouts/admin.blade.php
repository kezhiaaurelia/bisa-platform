<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — BISA')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">

    {{-- Immediate Dark Mode Initialization (Prevents FOUT) --}}
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('bisa_theme');
                if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-slate-900 dark:bg-[#0B0D13] dark:text-slate-100 font-sans antialiased transition-colors duration-200 selection:bg-bisa selection:text-white"
      x-data="adminShell()"
      @keydown.window.ctrl.k.prevent="openPalette()"
      @keydown.window.meta.k.prevent="openPalette()"
      @keydown.window.escape="closeAllModals()"
      @confirm-delete.window="openDeleteModal($event.detail)"
      @admin-toast.window="showToast($event.detail.message, $event.detail.type || 'success')">

    @php
        $openTicketsCount = \App\Models\SupportTicket::where('status', 'open')->count();

        $navSections = [
            [
                'key' => 'akademik',
                'label' => 'Akademik & Soal',
                'items' => [
                    ['label' => 'Kategori Ujian', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'icon' => 'bi-folder2-open'],
                    ['label' => 'Mata Pelajaran', 'route' => 'admin.subjects.index', 'active' => 'admin.subjects.*', 'icon' => 'bi-journals'],
                    ['label' => 'Bank Soal', 'route' => 'admin.questions.index', 'active' => 'admin.questions.*', 'icon' => 'bi-journal-text'],
                    ['label' => 'Import Excel', 'route' => 'admin.import.index', 'active' => 'admin.import.*', 'icon' => 'bi-file-earmark-arrow-up'],
                    ['label' => 'Kuis & Timer', 'route' => 'admin.quizzes.index', 'active' => 'admin.quizzes.*', 'icon' => 'bi-stopwatch'],
                ],
            ],
            [
                'key' => 'operasional',
                'label' => 'Event & Manajemen',
                'items' => [
                    ['label' => 'Event Tryout', 'route' => 'admin.tryout-events.index', 'active' => 'admin.tryout-events.*', 'icon' => 'bi-trophy'],
                    ['label' => 'Kelas Live', 'route' => 'admin.live-classes.index', 'active' => 'admin.live-classes.*', 'icon' => 'bi-camera-video'],
                    ['label' => 'Data Siswa', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'bi-people'],
                    ['label' => 'Transaksi VIP', 'route' => 'admin.transactions.index', 'active' => 'admin.transactions.*', 'icon' => 'bi-credit-card-2-front'],
                    ['label' => 'Moderasi Tiket', 'route' => 'admin.moderation.index', 'active' => 'admin.moderation.*', 'icon' => 'bi-chat-square-dots', 'badge' => $openTicketsCount],
                    ['label' => 'Laporan & Analitik', 'route' => 'admin.analytics.index', 'active' => 'admin.analytics.*', 'icon' => 'bi-bar-chart-line'],
                ],
            ],
        ];
    @endphp

    <div class="min-h-screen flex lg:p-3 lg:gap-4 bg-slate-100/70 dark:bg-[#0B0D13]">

        {{-- Mobile Drawer Backdrop --}}
        <div x-show="mobileOpen"
             x-cloak
             x-transition.opacity
             @click="mobileOpen = false"
             class="fixed inset-0 bg-slate-950/50 backdrop-blur-xs z-40 lg:hidden"></div>

        {{-- Modern Floating Pill Sidebar --}}
        <aside :class="[
                    sidebarCollapsed ? 'lg:w-[78px]' : 'lg:w-[264px]',
                    mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
                ]"
               class="fixed lg:sticky top-3 left-3 lg:top-3 lg:left-0 z-50 h-[calc(100vh-1.5rem)] w-[264px] rounded-[28px] bg-white/90 dark:bg-[#11141C]/90 backdrop-blur-xl border border-slate-200/80 dark:border-white/10 shadow-xl shadow-slate-900/5 dark:shadow-black/40 flex flex-col justify-between overflow-hidden transition-all duration-200 ease-out shrink-0">

            {{-- Top Brand Row --}}
            <div class="h-16 px-4 border-b border-slate-100 dark:border-white/8 flex items-center justify-between gap-2 shrink-0">
                <a href="{{ route('admin.dashboard') }}"
                   :class="sidebarCollapsed ? 'lg:justify-center lg:w-full' : ''"
                   class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="BISA"
                         class="w-9 h-9 rounded-xl object-contain shrink-0 shadow-xs ring-1 ring-slate-200/70 dark:ring-white/10 bg-white p-0.5">
                    <div x-show="!sidebarCollapsed" x-transition.opacity class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="font-black text-[15px] tracking-tight text-slate-900 dark:text-white">BiSA</span>
                            <span class="px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider rounded-md bg-bisa-50 dark:bg-bisa/20 text-bisa border border-bisa/20">Admin</span>
                        </div>
                        <div class="text-[11px] text-slate-400 font-medium truncate">Academic Control Panel</div>
                    </div>
                </a>

                <button @click="mobileOpen = false" type="button"
                        class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10 transition">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            {{-- Live Sidebar Filter (Expanded State Only) --}}
            <div x-show="!sidebarCollapsed" class="px-3.5 pt-3.5 pb-1 shrink-0">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[11px]"></i>
                    <input x-model="sidebarFilter"
                           type="text"
                           placeholder="Filter menu..."
                           class="w-full pl-8 pr-7 py-2 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200/80 dark:border-white/10 text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-bisa focus:bg-white dark:focus:bg-[#161A24] transition">
                    <button x-show="sidebarFilter" x-cloak @click="sidebarFilter = ''" type="button"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <i class="bi bi-x-circle-fill text-[11px]"></i>
                    </button>
                </div>
            </div>

            {{-- Scrollable Navigation --}}
            <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-4 custom-admin-scroll">

                {{-- Primary Dashboard Link --}}
                @php $isDash = request()->routeIs('admin.dashboard'); @endphp
                <a href="{{ route('admin.dashboard') }}"
                   @mouseenter="showTooltip($event, 'Dashboard')"
                   @mouseleave="hideTooltip()"
                   @click="mobileOpen = false"
                   x-show="!sidebarFilter || 'dashboard'.includes(sidebarFilter.toLowerCase())"
                   :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''"
                   class="group relative flex items-center gap-3 px-3.5 py-2.5 rounded-full text-[13px] transition-all duration-150
                        {{ $isDash
                            ? 'bg-gradient-to-r from-bisa to-bisa-500 text-white font-bold shadow-md shadow-bisa/25'
                            : 'text-slate-600 dark:text-slate-300 font-semibold hover:bg-slate-100/90 dark:hover:bg-white/8 hover:text-slate-900 dark:hover:text-white' }}">
                    <i class="bi bi-grid-1x2-fill text-[15px] shrink-0 {{ $isDash ? 'text-white' : 'text-slate-400 group-hover:text-bisa transition-colors' }}"></i>
                    <span x-show="!sidebarCollapsed" class="truncate">Dashboard</span>
                    @if($isDash)
                        <span x-show="!sidebarCollapsed" class="ml-auto w-2 h-2 rounded-full bg-white/90 shrink-0"></span>
                    @endif
                </a>

                {{-- Collapsible Menu Sections --}}
                @foreach($navSections as $section)
                    <div class="space-y-1">
                        {{-- Section Toggle Header --}}
                        <button x-show="!sidebarCollapsed"
                                @click="toggleGroup('{{ $section['key'] }}')"
                                type="button"
                                class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">
                            <span>{{ $section['label'] }}</span>
                            <i class="bi bi-chevron-down text-[10px] transition-transform duration-200"
                               :class="groups['{{ $section['key'] }}'] ? 'rotate-0' : '-rotate-90'"></i>
                        </button>

                        <div x-show="sidebarCollapsed" x-cloak class="mx-3 my-2 border-t border-slate-200/70 dark:border-white/10"></div>

                        {{-- Section Items --}}
                        <div x-show="sidebarCollapsed || groups['{{ $section['key'] }}'] || sidebarFilter.trim() !== ''"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="space-y-0.5">
                            @foreach($section['items'] as $item)
                                @php $isActive = request()->routeIs($item['active']); @endphp
                                <a href="{{ route($item['route']) }}"
                                   @mouseenter="showTooltip($event, '{{ $item['label'] }}')"
                                   @mouseleave="hideTooltip()"
                                   @click="mobileOpen = false"
                                   x-show="!sidebarFilter || '{{ strtolower($item['label']) }}'.includes(sidebarFilter.toLowerCase())"
                                   :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''"
                                   class="group relative flex items-center justify-between gap-2.5 px-3.5 py-2 rounded-full text-[13px] transition-all duration-150
                                        {{ $isActive
                                            ? 'bg-gradient-to-r from-bisa to-bisa-500 text-white font-bold shadow-md shadow-bisa/25'
                                            : 'text-slate-600 dark:text-slate-300 font-medium hover:bg-slate-100/90 dark:hover:bg-white/8 hover:text-slate-900 dark:hover:text-white' }}">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <i class="bi {{ $item['icon'] }} text-[15px] shrink-0 {{ $isActive ? 'text-white' : 'text-slate-400 group-hover:text-bisa transition-colors' }}"></i>
                                        <span x-show="!sidebarCollapsed" class="truncate">{{ $item['label'] }}</span>
                                    </div>

                                    @if(!empty($item['badge']) && $item['badge'] > 0)
                                        <span x-show="!sidebarCollapsed"
                                              class="px-2 py-0.5 text-[10px] font-black rounded-full {{ $isActive ? 'bg-white text-bisa' : 'bg-rose-500 text-white' }} leading-none">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            {{-- Clean Workspace & Profile Footer --}}
            <div class="p-3 border-t border-slate-100 dark:border-white/8 space-y-2 shrink-0 bg-slate-50/70 dark:bg-white/[0.02]">
                {{-- Switch to Student View Button --}}
                <a href="{{ route('dashboard') }}" target="_blank"
                   @mouseenter="showTooltip($event, 'Buka Portal Siswa')"
                   @mouseleave="hideTooltip()"
                   :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''"
                   class="flex items-center justify-between gap-2 px-3.5 py-2 rounded-full bg-white dark:bg-white/5 border border-slate-200/80 dark:border-white/10 hover:border-bisa text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-bisa transition shadow-2xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <i class="bi bi-mortarboard-fill text-bisa text-sm shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Portal Siswa</span>
                    </div>
                    <i x-show="!sidebarCollapsed" class="bi bi-box-arrow-up-right text-[11px] text-slate-400"></i>
                </a>

                {{-- Admin User Card --}}
                <div :class="sidebarCollapsed ? 'lg:justify-center lg:px-1' : ''"
                     class="flex items-center justify-between gap-2 px-2 py-1.5 rounded-full">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-bisa to-amber-500 text-white font-black text-xs flex items-center justify-center shrink-0 shadow-xs">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div x-show="!sidebarCollapsed" class="min-w-0">
                            <div class="text-xs font-bold text-slate-800 dark:text-white truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <form x-show="!sidebarCollapsed" method="POST" action="{{ route('logout') }}" title="Keluar">
                        @csrf
                        <button type="submit"
                                class="p-2 rounded-full text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                            <i class="bi bi-box-arrow-right text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Floating Tooltip for Collapsed Sidebar (JS Driven) --}}
        <div x-show="tooltip.show && sidebarCollapsed"
             x-cloak
             x-transition.opacity.duration.100ms
             :style="`top: ${tooltip.y}px; left: ${tooltip.x}px;`"
             class="fixed z-50 -translate-y-1/2 px-2.5 py-1.5 rounded-lg bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-bold shadow-lg pointer-events-none whitespace-nowrap hidden lg:block">
            <span x-text="tooltip.text"></span>
        </div>

        {{-- Right Workspace Area --}}
        <div class="flex-1 min-w-0 flex flex-col min-h-[calc(100vh-1.5rem)]">

            {{-- Floating Pill Top Header Bar --}}
            <header class="sticky top-3 z-30 h-15 mx-3 sm:mx-4 lg:mx-2 mt-3 lg:mt-0 rounded-full bg-white/88 dark:bg-[#11141C]/88 backdrop-blur-xl border border-slate-200/80 dark:border-white/10 shadow-lg shadow-slate-900/5 dark:shadow-black/30 px-4 sm:px-5 flex items-center justify-between gap-4 transition-all duration-200">
                <div class="flex items-center gap-3 min-w-0">
                    {{-- Mobile Drawer Button --}}
                    <button @click="mobileOpen = true" type="button"
                            class="lg:hidden w-9 h-9 inline-flex items-center justify-center rounded-full border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/10 transition">
                        <i class="bi bi-list text-lg"></i>
                    </button>

                    {{-- Desktop Sidebar Collapse Button --}}
                    <button @click="toggleSidebar()" type="button" title="Lipat / Perluas Sidebar"
                            class="hidden lg:inline-flex w-9 h-9 items-center justify-center rounded-full border border-slate-200/80 dark:border-white/10 text-slate-500 dark:text-slate-300 hover:text-bisa hover:border-bisa/40 hover:bg-bisa-50/40 dark:hover:bg-white/5 transition">
                        <i class="bi text-sm" :class="sidebarCollapsed ? 'bi-layout-sidebar' : 'bi-layout-sidebar-inset'"></i>
                    </button>

                    <div class="flex items-center gap-2 text-xs min-w-0">
                        <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full bg-bisa-50 dark:bg-bisa/15 text-bisa-700 dark:text-bisa-300 font-bold text-[11px]">Admin</span>
                        <i class="hidden sm:inline bi bi-chevron-right text-[10px] text-slate-300 dark:text-slate-600"></i>
                        <span class="text-sm font-extrabold text-slate-900 dark:text-white truncate">
                            @yield('page_title', 'Dashboard')
                        </span>
                    </div>
                </div>

                {{-- Topbar Right Tools --}}
                <div class="flex items-center gap-2">
                    <button @click="openPalette()" type="button"
                            class="hidden sm:flex items-center gap-2.5 px-4 py-2 rounded-full bg-slate-100/85 dark:bg-white/5 hover:bg-slate-200/75 dark:hover:bg-white/10 border border-slate-200/80 dark:border-white/10 text-xs text-slate-500 dark:text-slate-300 transition">
                        <i class="bi bi-search text-xs"></i>
                        <span>Cari cepat...</span>
                        <kbd class="px-2 py-0.5 text-[10px] font-mono bg-white dark:bg-[#1E222D] border border-slate-200 dark:border-white/10 rounded-full text-slate-400">Ctrl K</kbd>
                    </button>

                    <button @click="openPalette()" type="button" title="Cari Menu"
                            class="sm:hidden w-9 h-9 inline-flex items-center justify-center rounded-full border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300">
                        <i class="bi bi-search text-sm"></i>
                    </button>

                    {{-- Theme Toggle --}}
                    <button @click="$store.theme.toggle()" type="button" title="Ganti Tema Gelap / Terang"
                            class="w-9 h-9 rounded-full border border-slate-200/80 dark:border-white/10 bg-white dark:bg-white/5 text-slate-600 dark:text-amber-400 hover:border-bisa/40 hover:bg-slate-50 dark:hover:bg-white/10 transition flex items-center justify-center">
                        <i class="bi text-sm" :class="$store.theme.dark ? 'bi-sun-fill text-amber-400' : 'bi-moon-stars-fill text-slate-700'"></i>
                    </button>
                </div>
            </header>

            {{-- Main Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-6 max-w-[1440px] w-full mx-auto">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition
                         class="mb-6 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/40 text-emerald-800 dark:text-emerald-300 text-xs font-bold flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-check-circle-fill text-base text-emerald-600 dark:text-emerald-400"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" type="button" class="text-emerald-600 hover:opacity-70"><i class="bi bi-x-lg"></i></button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="mb-6 p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/40 text-rose-800 dark:text-rose-300 text-xs font-bold flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-exclamation-triangle-fill text-base text-rose-600 dark:text-rose-400"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" type="button" class="text-rose-600 hover:opacity-70"><i class="bi bi-x-lg"></i></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Command Palette Modal (Ctrl+K Quick Jump) --}}
    <div x-show="paletteOpen" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-start justify-center pt-20 p-4">
        <div @click.outside="paletteOpen = false"
             class="bg-white dark:bg-[#161922] w-full max-w-lg rounded-2xl border border-slate-200 dark:border-white/10 shadow-2xl overflow-hidden animate-scale-in">
            <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-100 dark:border-white/10">
                <i class="bi bi-search text-slate-400"></i>
                <input x-ref="paletteInput"
                       x-model="paletteQuery"
                       type="text"
                       placeholder="Ketik nama menu atau aksi (misal: soal, import, kuis, user)..."
                       class="flex-1 bg-transparent text-sm text-charcoal-dark dark:text-white focus:outline-none">
                <button @click="paletteOpen = false" type="button" class="text-[11px] font-bold text-slate-400 hover:text-slate-600">ESC</button>
            </div>
            <div class="max-h-72 overflow-y-auto p-2 space-y-1">
                <template x-for="item in filteredLinks()" :key="item.url">
                    <a :href="item.url"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-bisa-50 dark:hover:bg-white/5 text-xs font-semibold text-charcoal-dark dark:text-slate-200 transition group">
                        <div class="flex items-center gap-3">
                            <i class="bi text-sm text-slate-400 group-hover:text-bisa" :class="item.icon"></i>
                            <span x-text="item.label"></span>
                        </div>
                        <span class="text-[10px] text-slate-400" x-text="item.group"></span>
                    </a>
                </template>
                <div x-show="filteredLinks().length === 0" class="py-8 text-center text-xs text-slate-400">
                    Menu tidak ditemukan.
                </div>
            </div>
        </div>
    </div>

    {{-- Reusable Delete Confirmation Modal --}}
    <div x-show="deleteModal.open" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="deleteModal.open = false"
             class="bg-white dark:bg-[#161922] max-w-md w-full rounded-3xl p-6 border border-slate-200 dark:border-white/10 shadow-2xl animate-scale-in">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-2xl bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center text-xl shrink-0">
                    <i class="bi bi-trash3-fill"></i>
                </div>
                <div>
                    <h3 class="text-base font-black text-charcoal-dark dark:text-white" x-text="deleteModal.title"></h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed" x-text="deleteModal.message"></p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2.5">
                <button @click="deleteModal.open = false" type="button"
                        class="px-4 py-2 rounded-xl border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition">
                    Batal
                </button>
                <button @click="submitDelete()" type="button"
                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition">
                    Ya, Hapus Data
                </button>
            </div>
        </div>
    </div>

    {{-- Floating JS Toast Notification --}}
    <div x-show="toast.show" x-cloak x-transition
         class="fixed bottom-5 right-5 z-50 max-w-sm px-4 py-3 rounded-2xl shadow-xl border text-xs font-bold flex items-center gap-2.5"
         :class="toast.type === 'error'
            ? 'bg-rose-600 text-white border-rose-500'
            : 'bg-charcoal-dark dark:bg-white text-white dark:text-charcoal-dark border-white/10'">
        <i class="bi" :class="toast.type === 'error' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill text-emerald-400 dark:text-emerald-600'"></i>
        <span x-text="toast.message"></span>
    </div>

    <script>
        function adminShell() {
            const links = [
                { label: 'Dashboard Admin', group: 'Utama', icon: 'bi-grid-1x2-fill', url: '{{ route('admin.dashboard') }}' },
                { label: 'Kategori Ujian', group: 'Akademik', icon: 'bi-folder2-open', url: '{{ route('admin.categories.index') }}' },
                { label: 'Mata Pelajaran & Subtes', group: 'Akademik', icon: 'bi-journals', url: '{{ route('admin.subjects.index') }}' },
                { label: 'Bank Soal Akademik', group: 'Akademik', icon: 'bi-journal-text', url: '{{ route('admin.questions.index') }}' },
                { label: 'Tambah Soal Baru', group: 'Akademik', icon: 'bi-plus-circle', url: '{{ route('admin.questions.create') }}' },
                { label: 'Import Excel / CSV', group: 'Akademik', icon: 'bi-file-earmark-arrow-up', url: '{{ route('admin.import.index') }}' },
                { label: 'Kuis & Timer', group: 'Akademik', icon: 'bi-stopwatch', url: '{{ route('admin.quizzes.index') }}' },
                { label: 'Buat Kuis / Tryout Baru', group: 'Akademik', icon: 'bi-plus-square', url: '{{ route('admin.quizzes.create') }}' },
                { label: 'Event Tryout Akbar', group: 'Operasional', icon: 'bi-trophy', url: '{{ route('admin.tryout-events.index') }}' },
                { label: 'Kelola Kelas Live', group: 'Operasional', icon: 'bi-camera-video', url: '{{ route('admin.live-classes.index') }}' },
                { label: 'Data Siswa', group: 'Operasional', icon: 'bi-people', url: '{{ route('admin.users.index') }}' },
                { label: 'Transaksi VIP', group: 'Operasional', icon: 'bi-credit-card-2-front', url: '{{ route('admin.transactions.index') }}' },
                { label: 'Moderasi Tiket', group: 'Operasional', icon: 'bi-chat-square-dots', url: '{{ route('admin.moderation.index') }}' },
                { label: 'Laporan & Analitik', group: 'Operasional', icon: 'bi-bar-chart-line', url: '{{ route('admin.analytics.index') }}' },
            ];

            let savedGroups = { akademik: true, operasional: true };
            try {
                const raw = localStorage.getItem('bisa_admin_sidebar_groups');
                if (raw) savedGroups = { ...savedGroups, ...JSON.parse(raw) };
            } catch (e) {}

            return {
                mobileOpen: false,
                sidebarCollapsed: localStorage.getItem('bisa_admin_sidebar_collapsed') === 'true',
                sidebarFilter: '',
                groups: savedGroups,
                tooltip: { show: false, text: '', x: 86, y: 0 },
                paletteOpen: false,
                paletteQuery: '',
                deleteModal: { open: false, title: '', message: '', formEl: null },
                toast: { show: false, message: '', type: 'success', timer: null },

                toggleSidebar() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('bisa_admin_sidebar_collapsed', this.sidebarCollapsed ? 'true' : 'false');
                    this.tooltip.show = false;
                },
                toggleGroup(key) {
                    this.groups[key] = !this.groups[key];
                    localStorage.setItem('bisa_admin_sidebar_groups', JSON.stringify(this.groups));
                },
                showTooltip(event, text) {
                    if (!this.sidebarCollapsed) return;
                    const rect = event.currentTarget.getBoundingClientRect();
                    this.tooltip = {
                        show: true,
                        text,
                        x: rect.right + 10,
                        y: rect.top + rect.height / 2,
                    };
                },
                hideTooltip() {
                    this.tooltip.show = false;
                },
                openPalette() {
                    this.paletteQuery = '';
                    this.paletteOpen = true;
                    this.$nextTick(() => this.$refs.paletteInput?.focus());
                },
                filteredLinks() {
                    const q = this.paletteQuery.toLowerCase().trim();
                    if (!q) return links;
                    return links.filter(l => l.label.toLowerCase().includes(q) || l.group.toLowerCase().includes(q));
                },
                openDeleteModal(detail) {
                    this.deleteModal = {
                        open: true,
                        title: detail.title || 'Konfirmasi Hapus',
                        message: detail.message || 'Apakah Anda yakin ingin menghapus data ini?',
                        formEl: detail.formEl || null,
                    };
                },
                submitDelete() {
                    if (this.deleteModal.formEl) {
                        this.deleteModal.formEl.submit();
                    }
                    this.deleteModal.open = false;
                },
                closeAllModals() {
                    this.paletteOpen = false;
                    this.deleteModal.open = false;
                    this.mobileOpen = false;
                },
                showToast(message, type = 'success') {
                    clearTimeout(this.toast.timer);
                    this.toast = { show: true, message, type, timer: null };
                    this.toast.timer = setTimeout(() => { this.toast.show = false; }, 3500);
                }
            };
        }

        window.confirmDeleteForm = function(event, title, message) {
            event.preventDefault();
            window.dispatchEvent(new CustomEvent('confirm-delete', {
                detail: { formEl: event.target, title, message }
            }));
            return false;
        };
    </script>

    @stack('scripts')
</body>
</html>
