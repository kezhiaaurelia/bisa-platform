@extends('layouts.admin')

@section('title', 'Kelola Bank Soal — BISA')
@section('page_title', 'Kelola Bank Soal')

@section('content')
<div class="space-y-6 animate-fade-in-up" x-data="questionBank()">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Bank Soal Akademik</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Kelola pertanyaan, pilihan jawaban A–E, kunci jawaban, dan pembahasan (Manual / AI).</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.import.index') }}"
               class="px-4 py-2.5 bg-white dark:bg-[#161922] border border-slate-200 dark:border-white/10 hover:border-bisa text-charcoal-dark dark:text-slate-200 text-xs font-bold rounded-xl transition flex items-center gap-2 shadow-xs">
                <i class="bi bi-file-earmark-arrow-up text-bisa"></i>
                <span>Import Excel / CSV</span>
            </a>
            <a href="{{ route('admin.questions.create') }}"
               class="px-4 py-2.5 bg-bisa hover:bg-bisa-dark text-white text-xs font-bold rounded-xl transition shadow-md shadow-bisa/20 flex items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Soal Manual</span>
            </a>
        </div>
    </div>

    {{-- Filter Bar (Server Filters + Live JS Search) --}}
    <div class="bg-white dark:bg-[#161922] p-4 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs flex flex-wrap items-center justify-between gap-3 text-xs">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="flex flex-wrap items-center gap-2.5">
            <select name="subject_id" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1E222D] text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                <option value="">-- Semua Subtes --</option>
                @foreach($subjects as $s)
                    <option value="{{ $s->id }}" {{ $subjectId == $s->id ? 'selected' : '' }}>
                        {{ $s->category ? $s->category->name . ' - ' : '' }}{{ $s->name }}
                    </option>
                @endforeach
            </select>

            <select name="difficulty" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1E222D] text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                <option value="">-- Semua Kesulitan --</option>
                <option value="easy" {{ $difficulty === 'easy' ? 'selected' : '' }}>Mudah (Easy)</option>
                <option value="medium" {{ $difficulty === 'medium' ? 'selected' : '' }}>Sedang (Medium)</option>
                <option value="hard" {{ $difficulty === 'hard' ? 'selected' : '' }}>Sulit (Hard)</option>
            </select>

            <select name="source" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#1E222D] text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                <option value="">-- Sumber Pembahasan --</option>
                <option value="manual" {{ $source === 'manual' ? 'selected' : '' }}>Manual</option>
                <option value="ai" {{ $source === 'ai' ? 'selected' : '' }}>AI Assistant</option>
            </select>

            @if($subjectId || $difficulty || $source)
                <a href="{{ route('admin.questions.index') }}" class="px-3 py-2 rounded-xl text-rose-600 dark:text-rose-400 font-bold hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                    Reset
                </a>
            @endif
        </form>

        <div class="relative w-full sm:w-64">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input x-model="search" type="text" placeholder="Cari teks soal di halaman ini..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
        </div>
    </div>

    {{-- Questions Table --}}
    <div class="bg-white dark:bg-[#161922] rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-white/5 border-b border-slate-200/80 dark:border-white/10 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="p-4 w-2/5">Pertanyaan</th>
                        <th class="p-4">Subtes / Kategori</th>
                        <th class="p-4 text-center">Kunci</th>
                        <th class="p-4 text-center">Kesulitan</th>
                        <th class="p-4 text-center">Pembahasan</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                    @forelse($questions as $q)
                        @php
                            $correct = $q->options->firstWhere('is_correct', true);
                            $payload = [
                                'id' => $q->id,
                                'question_text' => $q->question_text,
                                'subject' => ($q->subject?->category?->name ? $q->subject->category->name . ' - ' : '') . ($q->subject?->name ?? 'Umum'),
                                'difficulty' => ucfirst($q->difficulty),
                                'explanation' => $q->explanation ?: 'Belum ada pembahasan tertulis.',
                                'source' => $q->explanation_source === 'ai' ? 'AI Assisted' : 'Manual',
                                'options' => $q->options->map(fn ($o) => ['key' => $o->option_key, 'text' => $o->option_text, 'is_correct' => (bool) $o->is_correct])->values(),
                            ];
                        @endphp
                        <tr x-show="!search || {{ Js::from(strtolower($q->question_text . ' ' . ($q->subject->name ?? ''))) }}.includes(search.toLowerCase())"
                            class="hover:bg-slate-50/70 dark:hover:bg-white/5 transition">
                            <td class="p-4">
                                <div class="font-bold text-charcoal-dark dark:text-white line-clamp-2 leading-relaxed">
                                    {{ $q->question_text }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-2">
                                    <span>{{ $q->options->count() }} Pilihan Jawaban</span>
                                    @if($q->image)
                                        <span class="text-blue-500 font-bold inline-flex items-center gap-0.5"><i class="bi bi-image"></i> Gambar</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-charcoal-dark dark:text-slate-200">{{ $q->subject ? $q->subject->name : '—' }}</span>
                                <div class="text-[10px] text-slate-400">
                                    {{ $q->subject && $q->subject->category ? $q->subject->category->name : '' }}
                                </div>
                            </td>
                            <td class="p-4 text-center">
                                <span class="w-7 h-7 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 font-black text-xs inline-flex items-center justify-center border border-emerald-200 dark:border-emerald-800/40">
                                    {{ $correct ? $correct->option_key : '—' }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase
                                    {{ $q->difficulty === 'easy' ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300' : '' }}
                                    {{ $q->difficulty === 'medium' ? 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300' : '' }}
                                    {{ $q->difficulty === 'hard' ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300' : '' }}
                                ">
                                    {{ $q->difficulty }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold {{ $q->explanation_source === 'ai' ? 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300' : 'bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300' }}">
                                    <i class="bi {{ $q->explanation_source === 'ai' ? 'bi-robot' : 'bi-pencil' }}"></i>
                                    {{ $q->explanation_source === 'ai' ? 'AI Draft' : 'Manual' }}
                                </span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-1.5">
                                <button type="button" @click="openPreview({{ Js::from($payload) }})"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 dark:bg-white/10 text-slate-700 dark:text-slate-200 font-bold hover:bg-slate-200 dark:hover:bg-white/20 transition">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="{{ route('admin.questions.edit', $q->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-bisa-50 dark:bg-bisa-950/40 text-bisa font-bold hover:bg-bisa hover:text-white transition">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST" class="inline"
                                      onsubmit="return confirmDeleteForm(event, 'Hapus Soal?', 'Soal #{{ $q->id }} akan dihapus permanen beserta seluruh opsinya.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 font-bold hover:bg-rose-600 hover:text-white transition">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-slate-400">Belum ada soal dalam bank soal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($questions->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-white/10">
                {{ $questions->links() }}
            </div>
        @endif
    </div>

    {{-- Quick Question Preview Modal (JS) --}}
    <div x-show="preview.open" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="preview.open = false"
             class="bg-white dark:bg-[#161922] max-w-2xl w-full rounded-3xl p-6 sm:p-7 border border-slate-200 dark:border-white/10 shadow-2xl max-h-[85vh] overflow-y-auto animate-scale-in">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-white/10 mb-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-bisa" x-text="preview.data.subject"></span>
                    <h3 class="text-base font-black text-charcoal-dark dark:text-white">Pratinjau Butir Soal #<span x-text="preview.data.id"></span></h3>
                </div>
                <button @click="preview.open = false" type="button" class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-500 hover:text-charcoal-dark flex items-center justify-center">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>

            <div class="space-y-4 text-xs">
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-100 dark:border-white/5 text-sm font-medium text-charcoal-dark dark:text-white leading-relaxed"
                     x-text="preview.data.question_text"></div>

                <div class="space-y-2">
                    <template x-for="opt in preview.data.options" :key="opt.key">
                        <div class="flex items-start gap-3 p-3 rounded-xl border"
                             :class="opt.is_correct
                                ? 'bg-emerald-50 dark:bg-emerald-950/30 border-emerald-300 dark:border-emerald-700/50 text-emerald-900 dark:text-emerald-200 font-bold'
                                : 'bg-white dark:bg-[#1E222D] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                            <span class="w-6 h-6 rounded-lg flex items-center justify-center font-black text-xs shrink-0"
                                  :class="opt.is_correct ? 'bg-emerald-600 text-white' : 'bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-slate-300'"
                                  x-text="opt.key"></span>
                            <span class="flex-1 pt-0.5" x-text="opt.text"></span>
                            <span x-show="opt.is_correct" class="text-emerald-600 dark:text-emerald-400 font-black">✓ Kunci</span>
                        </div>
                    </template>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50/70 dark:bg-amber-950/20 border border-amber-200/70 dark:border-amber-800/30">
                    <div class="font-bold text-amber-800 dark:text-amber-300 mb-1 flex items-center justify-between">
                        <span><i class="bi bi-lightbulb-fill"></i> Pembahasan</span>
                        <span class="text-[10px]" x-text="preview.data.source"></span>
                    </div>
                    <p class="text-slate-700 dark:text-slate-300 whitespace-pre-line leading-relaxed" x-text="preview.data.explanation"></p>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function questionBank() {
        return {
            search: '',
            preview: { open: false, data: { options: [] } },
            openPreview(payload) {
                this.preview.data = payload;
                this.preview.open = true;
            }
        };
    }
</script>
@endpush
@endsection
