@extends('layouts.app')

@section('title', 'KakAI — Tutor AI Persiapan PTN & Ujian Mandiri')

@section('content')
<div class="relative overflow-hidden bg-[#FFFBF5] dark:bg-[#0B0D13] min-h-screen pb-16 transition-colors duration-200">
    {{-- Editorial Notebook Grid Background --}}
    <div class="absolute inset-0 opacity-[0.035] dark:opacity-[0.05] pointer-events-none"
         style="background-image: linear-gradient(to right, #2B2E38 1px, transparent 1px), linear-gradient(to bottom, #2B2E38 1px, transparent 1px); background-size: 36px 36px;">
    </div>

    {{-- Asymmetrical Editorial Header --}}
    <section class="relative pt-10 pb-8 border-b border-amber-200/50 dark:border-white/5">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-3 animate-slide-left">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 text-xs font-extrabold text-charcoal-dark dark:text-slate-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Online 24/7 • Tutor AI</span>
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-charcoal-dark dark:text-white leading-tight tracking-tight">
                        Konsultasi Konsep Bareng
                        <span class="text-bisa">KakAI</span>
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 max-w-xl leading-relaxed">
                        Bedah logika soal sulit, rumus cepat kuantitatif, dan strategi persiapan SNBT, TKA, hingga Ujian Mandiri kapan saja.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0 animate-slide-right">
                    <div class="sticker-badge hidden sm:flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-white dark:bg-[#161922] border border-charcoal/10 dark:border-white/15 rotate-2 animate-bob-reverse">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Maskot KakAI" class="w-10 h-10 object-contain">
                        <div class="text-[11px]">
                            <div class="font-black text-charcoal-dark dark:text-white">Asisten Belajar BISA</div>
                            <div class="text-slate-400">Konsep + Trik + Analogi</div>
                        </div>
                    </div>
                    <a href="{{ route('practice.index') }}" class="px-5 py-2.5 bg-charcoal-dark dark:bg-bisa hover:bg-bisa dark:hover:bg-bisa-dark text-white rounded-full text-xs font-extrabold transition inline-flex items-center gap-2 shadow-sm">
                        <i class="bi bi-pencil-square"></i>
                        <span>Mode Latihan</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-8 relative z-10">
        {{-- Chat Box Area --}}
        <div x-data="kakaiChat(@js($history), @js($quota), @js($focusQuestion), @js($enabled))" class="bg-white dark:bg-[#161922] rounded-[32px] border border-charcoal/10 dark:border-white/10 shadow-xl overflow-hidden flex flex-col h-[620px] animate-fade-in-up">

            {{-- Message History Container --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-4" id="chatContainer">
                <template x-for="(msg, idx) in messages" :key="idx">
                    <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start items-start gap-3'">
                        <template x-if="msg.role === 'assistant'">
                            <div class="w-9 h-9 rounded-2xl bg-bisa text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm">
                                <i class="bi bi-robot"></i>
                            </div>
                        </template>

                        <div :class="msg.role === 'user' ? 'bg-bisa text-white rounded-2xl rounded-tr-none px-4 py-3 max-w-lg text-sm shadow-md' : 'bg-[#FFFBF5] dark:bg-white/5 text-charcoal-dark dark:text-gray-100 rounded-2xl rounded-tl-none px-5 py-4 max-w-xl text-sm border border-charcoal/10 dark:border-white/5 space-y-2.5'">
                            <div class="font-medium leading-relaxed whitespace-pre-line" x-text="msg.content"></div>

                            {{-- Detailed Structured Cards from KakAI --}}
                            <template x-if="msg.cards">
                                <div class="space-y-2 mt-3 pt-3 border-t border-charcoal/10 dark:border-white/10 text-xs">
                                    <template x-if="msg.cards.step_by_step && msg.cards.step_by_step.length">
                                        <div class="p-3 bg-slate-100 dark:bg-white/10 text-charcoal-dark dark:text-gray-200 rounded-xl">
                                            <span class="font-bold block mb-1">Langkah-langkah:</span>
                                            <ol class="list-decimal pl-4 space-y-1">
                                                <template x-for="(step, i) in msg.cards.step_by_step" :key="i">
                                                    <li class="whitespace-pre-line" x-text="step"></li>
                                                </template>
                                            </ol>
                                        </div>
                                    </template>
                                    <template x-if="msg.cards.concept">
                                        <div class="p-3 bg-blue-50 dark:bg-blue-950/30 text-blue-900 dark:text-blue-200 rounded-xl">
                                            <span class="font-bold block mb-0.5"><i class="bi bi-bullseye mr-1"></i>Konsep Kunci:</span>
                                            <span x-text="msg.cards.concept"></span>
                                        </div>
                                    </template>
                                    <template x-if="msg.cards.speed_trick">
                                        <div class="p-3 bg-amber-50 dark:bg-amber-950/30 text-amber-900 dark:text-amber-200 rounded-xl">
                                            <span class="font-bold block mb-0.5"><i class="bi bi-lightning-charge-fill mr-1"></i>Trik Cepat:</span>
                                            <span x-text="msg.cards.speed_trick"></span>
                                        </div>
                                    </template>
                                    <template x-if="msg.cards.analogy">
                                        <div class="p-3 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-900 dark:text-emerald-200 rounded-xl">
                                            <span class="font-bold block mb-0.5"><i class="bi bi-lightbulb-fill mr-1"></i>Analogi Mudah:</span>
                                            <span x-text="msg.cards.analogy"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Loading Indicator --}}
                <div x-show="loading" x-cloak class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-2xl bg-bisa text-white flex items-center justify-center text-sm animate-pulse">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div class="px-4 py-3 bg-slate-100 dark:bg-white/5 rounded-2xl text-xs text-slate-500 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-bisa animate-ping"></span>
                        <span>KakAI sedang menganalisis konsep dan merangkum pembahasan...</span>
                    </div>
                </div>
            </div>

            {{-- Quick Prompts Suggestions --}}
            <div class="px-6 py-3 bg-[#FFFBF5] dark:bg-white/5 border-t border-charcoal/10 dark:border-white/5 flex items-center gap-2 overflow-x-auto no-scrollbar text-xs whitespace-nowrap">
                <span class="text-slate-400 font-bold text-[11px]">Ide Pertanyaan:</span>
                <button type="button" @click="sendPredefined('Bagaimana trik cepat menaklukkan soal Silogisme di TPS?')" class="px-3.5 py-1.5 rounded-full bg-white dark:bg-white/10 border border-charcoal/10 dark:border-white/10 hover:border-bisa text-charcoal-dark dark:text-slate-300 hover:text-bisa transition font-semibold">
                    <i class="bi bi-lightbulb text-bisa mr-1"></i> Trik Silogisme TPS
                </button>
                <button type="button" @click="sendPredefined('Jelaskan strategi mengerjakan Penalaran Matematika dalam waktu terbatas')" class="px-3.5 py-1.5 rounded-full bg-white dark:bg-white/10 border border-charcoal/10 dark:border-white/10 hover:border-bisa text-charcoal-dark dark:text-slate-300 hover:text-bisa transition font-semibold">
                    <i class="bi bi-stopwatch text-purple-500 mr-1"></i> Strategi Waktu Pen. Mat
                </button>
                <button type="button" @click="sendPredefined('Bagaimana cara menghitung passing grade SNBT dengan sistem IRT?')" class="px-3.5 py-1.5 rounded-full bg-white dark:bg-white/10 border border-charcoal/10 dark:border-white/10 hover:border-bisa text-charcoal-dark dark:text-slate-300 hover:text-bisa transition font-semibold">
                    <i class="bi bi-bar-chart text-emerald-500 mr-1"></i> Cara Kerja Skor IRT
                </button>
            </div>

            {{-- Input Form Area --}}
            <div class="p-4 bg-white dark:bg-[#161922] border-t border-charcoal/10 dark:border-white/10">
                <form @submit.prevent="sendMessage()" class="flex items-center gap-3">
                    <input type="text"
                           x-model="inputPrompt"
                           placeholder="Tanya KakAI apa saja tentang soal, rumus, atau strategi masuk PTN..."
                           class="flex-1 px-5 py-3.5 rounded-full border border-charcoal/15 dark:border-white/10 bg-[#FFFBF5] dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa focus:ring-2 focus:ring-bisa/20 transition">
                    <button type="submit"
                            :disabled="loading || !inputPrompt.trim()"
                            class="px-6 py-3.5 bg-bisa hover:bg-bisa-dark disabled:opacity-50 text-white font-extrabold text-sm rounded-full shadow-md shadow-bisa/20 transition flex items-center gap-2 shrink-0">
                        <span>Kirim</span>
                        <i class="bi bi-send-fill text-xs"></i>
                    </button>
                </form>
                <div class="mt-2 flex items-center justify-between text-[11px] text-slate-400">
                    <span>Sisa pertanyaan hari ini: <b x-text="quota.remaining"></b>/<span x-text="quota.limit"></span></span>
                    <button type="button" @click="clearHistory()" class="hover:text-red-500 transition">Hapus riwayat</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function kakaiChat(history, quota, focusQuestion, enabled) {
    const greeting = {
        role: 'assistant',
        content: 'Halo pejuang PTN! Aku KakAI, tutor AI pribadimu di BISA. Ada konsep materi, trik rumus cepat, atau soal sulit yang ingin kamu bedah bersamaku hari ini?',
        cards: null
    };

    return {
        inputPrompt: '',
        loading: false,
        quota: quota,
        messages: (history && history.length) ? history : [greeting],

        init() {
            this.scrollToBottom();

            if (!enabled) {
                this.messages.push({ role: 'assistant', content: 'KakAI belum diaktifkan oleh pengelola. Coba lagi nanti ya.', cards: null });
                return;
            }

            // Dibuka dari tombol "Tanya KakAI soal ini": kirim sekali saja.
            if (focusQuestion) {
                window.history.replaceState({}, '', window.location.pathname);
                this.send('Tolong jelaskan soal ini langkah demi langkah:\n"' + focusQuestion.preview + '"', focusQuestion.id);
            }
        },

        sendMessage() {
            const text = this.inputPrompt;
            this.inputPrompt = '';
            return this.send(text, null);
        },

        sendPredefined(text) {
            return this.send(text, null);
        },

        async send(text, questionId) {
            if (!text || !text.trim() || this.loading) return;

            this.messages.push({ role: 'user', content: text, cards: null });
            this.loading = true;
            this.scrollToBottom();

            try {
                const res = await fetch("{{ route('kakai.ask') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ prompt: text, question_id: questionId })
                });
                const data = await res.json().catch(() => ({}));

                if (typeof data.remaining === 'number') {
                    this.quota.remaining = data.remaining;
                }

                if (res.ok && data.success && data.reply) {
                    this.messages.push({ role: 'assistant', content: data.reply.summary, cards: data.reply });
                } else {
                    let msg = data.message;
                    if (!msg && data.errors) {
                        const first = Object.values(data.errors)[0];
                        msg = Array.isArray(first) ? first[0] : null;
                    }
                    if (!msg && res.status === 419) msg = 'Sesi halaman sudah habis. Muat ulang halaman lalu coba lagi ya.';
                    if (!msg && res.status === 429) msg = 'Kamu terlalu cepat bertanya. Tunggu sebentar lalu coba lagi ya.';
                    this.messages.push({ role: 'assistant', content: msg || 'KakAI sedang bermasalah. Coba lagi beberapa saat lagi ya.', cards: null });
                }
            } catch (e) {
                this.messages.push({
                    role: 'assistant',
                    content: 'Maaf, terjadi gangguan koneksi sementara. Coba kirim lagi dalam beberapa saat.',
                    cards: null
                });
            } finally {
                this.loading = false;
                this.scrollToBottom();
            }
        },

        async clearHistory() {
            if (!confirm('Hapus seluruh riwayat percakapan dengan KakAI? Jatah harian tidak ikut kembali.')) return;

            try {
                const res = await fetch("{{ route('kakai.clear') }}", {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                if (res.ok) this.messages = [greeting];
            } catch (e) {
                // abaikan, riwayat tetap tampil
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const el = document.getElementById('chatContainer');
                if (el) el.scrollTop = el.scrollHeight;
            });
        }
    }
}
</script>
@endpush
@endsection
