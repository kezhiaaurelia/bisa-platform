<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'BISA — Belajar Intensif dan Simulasi Akademik')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">

    <meta name="description"
        content="Platform persiapan masuk perguruan tinggi dengan latihan soal, simulasi tryout, dan tracking progress belajar.">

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

<body
    x-data="{ lightboxSrc: null, lightboxCaption: '' }"
    @open-lightbox.window="lightboxSrc = $event.detail.src; lightboxCaption = $event.detail.caption || 'Pratinjau Gambar'"
    @keydown.window.escape="lightboxSrc = null"
    class="bg-slate-50 text-charcoal-dark dark:bg-[#0B0D13] dark:text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between transition-colors duration-200 selection:bg-bisa selection:text-white">

    <x-navbar />

    <main class="flex-grow">
        @yield('content')
    </main>

    <x-footer />

    {{-- Global Image Stimulus Lightbox Modal --}}
    <div x-show="lightboxSrc"
         x-cloak
         x-transition.opacity.duration.150ms
         @click="lightboxSrc = null"
         class="fixed inset-0 z-[70] bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6">
        <div @click.stop class="relative max-w-4xl w-full bg-white dark:bg-[#161922] rounded-3xl border border-slate-200 dark:border-white/10 shadow-2xl overflow-hidden animate-scale-in">
            <div class="px-5 py-3.5 border-b border-slate-100 dark:border-white/10 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-200">
                    <i class="bi bi-image text-bisa"></i>
                    <span x-text="lightboxCaption"></span>
                </div>
                <button @click="lightboxSrc = null" type="button"
                        class="w-8 h-8 rounded-full bg-slate-100 dark:bg-white/10 hover:bg-rose-500 hover:text-white text-slate-600 dark:text-slate-300 flex items-center justify-center transition">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>
            <div class="p-4 sm:p-6 bg-slate-50 dark:bg-[#0E1017] flex items-center justify-center max-h-[78vh] overflow-auto">
                <img :src="lightboxSrc" :alt="lightboxCaption" class="max-w-full max-h-[70vh] rounded-xl object-contain shadow-sm">
            </div>
        </div>
    </div>

    @stack('scripts')
</body>

</html>