@extends('layouts.admin')

@section('title', 'Tambah Soal — BISA')
@section('page_title', 'Tambah Soal Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in-up" x-data="{ correctKey: '{{ old('correct_answer', 'A') }}', aiLoading: false }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Tambah Soal Baru</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Masukkan pertanyaan, opsi jawaban A–E, kunci jawaban, dan pembahasan.</p>
        </div>
        <a href="{{ route('admin.questions.index') }}" class="text-xs font-bold text-slate-500 hover:text-bisa inline-flex items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/40 rounded-2xl text-xs text-rose-700 dark:text-rose-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-[#161922] rounded-2xl p-6 sm:p-8 border border-slate-200/80 dark:border-white/10 shadow-xs">
        <form action="{{ route('admin.questions.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="subject_id" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Mata Pelajaran / Subtes</label>
                    <select id="subject_id" name="subject_id" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                        <option value="">-- Pilih Subtes --</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->category ? $s->category->name . ' - ' : '' }}{{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="difficulty" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Tingkat Kesulitan</label>
                    <select id="difficulty" name="difficulty" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                        <option value="easy" {{ old('difficulty') === 'easy' ? 'selected' : '' }}>Mudah (Easy)</option>
                        <option value="medium" {{ old('difficulty', 'medium') === 'medium' ? 'selected' : '' }}>Sedang (Medium)</option>
                        <option value="hard" {{ old('difficulty') === 'hard' ? 'selected' : '' }}>Sulit (Hard)</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="question_text" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Teks Pertanyaan / Soal</label>
                <textarea id="question_text" name="question_text" rows="4" required
                          placeholder="Tuliskan teks pertanyaan soal secara lengkap..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">{{ old('question_text') }}</textarea>
            </div>

            {{-- Options A-E with Interactive Highlight --}}
            <div class="space-y-3 pt-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Pilihan Jawaban & Kunci Jawaban</label>
                    <span class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400">Kunci aktif: Opsi <span x-text="correctKey"></span></span>
                </div>

                @foreach(['A', 'B', 'C', 'D', 'E'] as $key)
                    <div class="flex items-center gap-3 p-3 rounded-2xl border transition"
                         :class="correctKey === '{{ $key }}' ? 'border-emerald-400 dark:border-emerald-600 bg-emerald-50/60 dark:bg-emerald-950/20' : 'border-slate-200/80 dark:border-white/10 bg-slate-50/50 dark:bg-white/5'">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="radio" name="correct_answer" value="{{ $key }}" x-model="correctKey"
                                   class="w-4 h-4 text-emerald-600 border-slate-300 focus:ring-emerald-500">
                            <span class="w-7 h-7 rounded-lg font-bold text-xs flex items-center justify-center transition"
                                  :class="correctKey === '{{ $key }}' ? 'bg-emerald-600 text-white' : 'bg-charcoal-dark text-white'">
                                {{ $key }}
                            </span>
                        </label>
                        <input type="text" name="options[{{ $key }}]" value="{{ old('options.' . $key) }}"
                               placeholder="Teks pilihan jawaban {{ $key }}{{ in_array($key, ['A','B','C','D']) ? ' (Wajib)' : ' (Opsional)' }}"
                               {{ in_array($key, ['A','B','C','D']) ? 'required' : '' }}
                               id="option_input_{{ $key }}"
                               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                    </div>
                @endforeach
            </div>

            {{-- Explanation (Manual or AI Assisted) --}}
            <div class="pt-4 border-t border-slate-100 dark:border-white/10 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <label for="explanation" class="block text-xs font-bold text-charcoal-dark dark:text-white uppercase tracking-wider">
                            <i class="bi bi-lightbulb-fill text-amber-500"></i> Pembahasan Soal
                        </label>
                        <p class="text-[11px] text-slate-400">Pilih mode manual atau klik bantuan AI untuk menyusun draf pembahasan.</p>
                    </div>

                    <button type="button" @click="generateAiDraft($data)" :disabled="aiLoading"
                            class="px-3.5 py-2 bg-purple-50 dark:bg-purple-950/40 hover:bg-purple-100 dark:hover:bg-purple-900/50 text-purple-700 dark:text-purple-300 text-xs font-bold rounded-xl border border-purple-200 dark:border-purple-700/40 transition inline-flex items-center gap-2 disabled:opacity-60">
                        <i class="bi" :class="aiLoading ? 'bi-arrow-repeat animate-spin' : 'bi-robot'"></i>
                        <span x-text="aiLoading ? 'Menyusun Draf...' : 'Bantu dengan AI'"></span>
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-6 text-xs text-slate-700 dark:text-slate-300 py-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="explanation_source" value="manual" {{ old('explanation_source', 'manual') === 'manual' ? 'checked' : '' }} id="source_manual" class="text-bisa focus:ring-bisa">
                        <span>Pembahasan Manual</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="explanation_source" value="ai" {{ old('explanation_source') === 'ai' ? 'checked' : '' }} id="source_ai" class="text-purple-600 focus:ring-purple-600">
                        <span>Pembahasan Dibantu AI</span>
                    </label>

                    <div class="sm:ml-auto flex items-center gap-2">
                        <span class="text-slate-400 text-[11px]">Status:</span>
                        <select name="explanation_status" class="px-2.5 py-1 rounded-lg border border-slate-200 dark:border-white/10 text-xs bg-white dark:bg-[#1E222D] text-charcoal-dark dark:text-white">
                            <option value="published" {{ old('explanation_status', 'published') === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                            <option value="draft" {{ old('explanation_status') === 'draft' ? 'selected' : '' }}>Draf</option>
                        </select>
                    </div>
                </div>

                <textarea id="explanation" name="explanation" rows="4"
                          placeholder="Tuliskan pembahasan detail atau klik tombol 'Bantu dengan AI' untuk membuat draf analisis..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">{{ old('explanation') }}</textarea>
            </div>

            <div class="pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer select-none text-xs font-semibold text-slate-700 dark:text-slate-300">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-bisa rounded border-slate-300 focus:ring-bisa">
                    <span>Soal aktif dan dapat dikerjakan siswa</span>
                </label>
            </div>

            <div class="pt-6 border-t border-slate-100 dark:border-white/10 flex justify-end gap-3">
                <a href="{{ route('admin.questions.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-bisa hover:bg-bisa-dark text-white text-xs font-bold transition shadow-md shadow-bisa/20">
                    Simpan Soal ke Bank Soal
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    async function generateAiDraft(scope) {
        const questionText = document.getElementById('question_text').value.trim();
        const correctRadio = document.querySelector('input[name="correct_answer"]:checked');
        const correctKey = correctRadio ? correctRadio.value : 'A';
        const correctInput = document.getElementById('option_input_' + correctKey);
        const correctText = correctInput ? correctInput.value : '';

        if (!questionText) {
            window.dispatchEvent(new CustomEvent('admin-toast', { detail: { message: 'Isi teks pertanyaan terlebih dahulu sebelum meminta bantuan AI.', type: 'error' } }));
            return;
        }

        scope.aiLoading = true;
        try {
            const res = await fetch('{{ route('admin.questions.aiExplanation') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ question_text: questionText, correct_answer: correctKey, correct_text: correctText })
            });
            const data = await res.json();
            if (data.success) {
                document.getElementById('explanation').value = data.draft;
                document.getElementById('source_ai').checked = true;
                window.dispatchEvent(new CustomEvent('admin-toast', { detail: { message: 'Draf pembahasan AI siap! Silakan tinjau atau edit sebelum menyimpan.' } }));
            }
        } catch (e) {
            window.dispatchEvent(new CustomEvent('admin-toast', { detail: { message: 'Gagal menghubungi generator pembahasan AI.', type: 'error' } }));
        } finally {
            scope.aiLoading = false;
        }
    }
</script>
@endpush
@endsection
