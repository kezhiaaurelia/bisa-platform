@extends('layouts.admin')

@section('title', 'Edit Kuis / Tryout — BISA')
@section('page_title', 'Edit Kuis / Tryout')

@section('content')
@php $attachedIds = $quiz->questions->pluck('id')->toArray(); @endphp

<div class="max-w-4xl mx-auto space-y-6 animate-fade-in-up" x-data="quizQuestionPicker({{ Js::from($attachedIds) }})">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Edit Kuis / Tryout</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Perbarui durasi waktu, passing grade, atau komposisi soal.</p>
        </div>
        <a href="{{ route('admin.quizzes.index') }}" class="text-xs font-bold text-slate-500 hover:text-bisa inline-flex items-center gap-1">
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
        <form action="{{ route('admin.quizzes.update', $quiz->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Judul Kuis / Tryout</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $quiz->title) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                </div>

                <div>
                    <label for="type" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Tipe Ujian</label>
                    <select id="type" name="type" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                        <option value="quiz" {{ old('type', $quiz->type) === 'quiz' ? 'selected' : '' }}>Kuis Subtes</option>
                        <option value="tryout" {{ old('type', $quiz->type) === 'tryout' ? 'selected' : '' }}>Simulasi Tryout Akbar</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Kategori Persiapan</label>
                    <select id="category_id" name="category_id"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                        <option value="">-- Semua / Umum --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $quiz->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="subject_id" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Mata Pelajaran (Opsional)</label>
                    <select id="subject_id" name="subject_id"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#1E222D] text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">
                        <option value="">-- Semua / Multi Subtes --</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}" {{ old('subject_id', $quiz->subject_id) == $s->id ? 'selected' : '' }}>
                                {{ $s->category ? $s->category->name . ' - ' : '' }}{{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Timer Section --}}
            <div class="p-6 bg-purple-50/70 dark:bg-purple-950/25 rounded-2xl border border-purple-200/80 dark:border-purple-800/40 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 flex items-center justify-center text-lg">
                        <i class="bi bi-stopwatch-fill"></i>
                    </span>
                    <div>
                        <h4 class="font-bold text-sm text-purple-950 dark:text-purple-200">Konfigurasi Sistem Timer & Penilaian</h4>
                        <p class="text-xs text-purple-700 dark:text-purple-300/80">Durasi ditentukan secara manual oleh admin dalam menit.</p>
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-4 pt-1">
                    <div>
                        <label for="duration_minutes" class="block text-xs font-bold text-purple-900 dark:text-purple-200 uppercase tracking-wider mb-1.5">Durasi (Menit)</label>
                        <input id="duration_minutes" type="number" name="duration_minutes" value="{{ old('duration_minutes', $quiz->duration_minutes) }}" min="1" max="300" required
                               class="w-full px-4 py-2.5 rounded-xl border border-purple-200 dark:border-purple-700/40 text-sm font-bold text-purple-900 dark:text-white bg-white dark:bg-[#1E222D] focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>

                    <div>
                        <label for="pass_percentage" class="block text-xs font-bold text-purple-900 dark:text-purple-200 uppercase tracking-wider mb-1.5">Passing Grade (%)</label>
                        <input id="pass_percentage" type="number" name="pass_percentage" value="{{ old('pass_percentage', $quiz->pass_percentage) }}" min="1" max="100" required
                               class="w-full px-4 py-2.5 rounded-xl border border-purple-200 dark:border-purple-700/40 text-sm font-bold text-purple-900 dark:text-white bg-white dark:bg-[#1E222D] focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>

                    <div>
                        <label for="difficulty" class="block text-xs font-bold text-purple-900 dark:text-purple-200 uppercase tracking-wider mb-1.5">Tingkat Kesulitan</label>
                        <select id="difficulty" name="difficulty" required
                                class="w-full px-4 py-2.5 rounded-xl border border-purple-200 dark:border-purple-700/40 text-sm font-bold text-purple-900 dark:text-white bg-white dark:bg-[#1E222D] focus:outline-none focus:ring-2 focus:ring-purple-400">
                            <option value="easy" {{ old('difficulty', $quiz->difficulty) === 'easy' ? 'selected' : '' }}>Mudah (Easy)</option>
                            <option value="medium" {{ old('difficulty', $quiz->difficulty) === 'medium' ? 'selected' : '' }}>Sedang (Medium)</option>
                            <option value="hard" {{ old('difficulty', $quiz->difficulty) === 'hard' ? 'selected' : '' }}>Sulit (Hard)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Petunjuk / Deskripsi Kuis</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-charcoal-dark dark:text-white focus:border-bisa focus:ring-2 focus:ring-bisa/20 focus:outline-none">{{ old('description', $quiz->description) }}</textarea>
            </div>

            {{-- Select Questions with JS Search --}}
            <div class="space-y-3 pt-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Pilih Soal yang Diujikan</label>
                        <p class="text-[11px] text-slate-400">Terpilih: <strong class="text-bisa" x-text="selectedCount"></strong> soal</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <input x-model="qSearch" type="text" placeholder="Cari soal / subtes..."
                               class="px-3 py-1.5 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/5 text-xs text-charcoal-dark dark:text-white focus:outline-none focus:border-bisa">
                        <button type="button" @click="toggleVisible(true)" class="px-2.5 py-1.5 rounded-lg bg-slate-100 dark:bg-white/10 text-[11px] font-bold text-slate-700 dark:text-slate-200 hover:bg-bisa hover:text-white transition">Pilih Semua</button>
                        <button type="button" @click="toggleVisible(false)" class="px-2.5 py-1.5 rounded-lg bg-slate-100 dark:bg-white/10 text-[11px] font-bold text-slate-500 hover:text-rose-500 transition">Reset</button>
                    </div>
                </div>

                <div class="max-h-72 overflow-y-auto space-y-2 p-3 bg-slate-50 dark:bg-white/5 rounded-2xl border border-slate-200 dark:border-white/10">
                    @foreach($questions as $q)
                        <label x-show="!qSearch || {{ Js::from(strtolower($q->question_text . ' ' . ($q->subject->name ?? ''))) }}.includes(qSearch.toLowerCase())"
                               class="question-pick-row flex items-start gap-3 p-3 rounded-xl bg-white dark:bg-[#161922] border border-slate-100 dark:border-white/10 hover:border-bisa cursor-pointer text-xs transition">
                            <input type="checkbox" name="questions[]" value="{{ $q->id }}"
                                   {{ in_array($q->id, $attachedIds) ? 'checked' : '' }}
                                   @change="recount()"
                                   class="mt-0.5 w-4 h-4 text-bisa rounded border-slate-300 focus:ring-bisa">
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-charcoal-dark dark:text-white line-clamp-1">{{ $q->question_text }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    {{ $q->subject ? $q->subject->name : 'Umum' }} • Kesulitan: {{ ucfirst($q->difficulty) }}
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer select-none text-xs font-semibold text-slate-700 dark:text-slate-300">
                    <input type="checkbox" name="is_active" value="1" {{ $quiz->is_active ? 'checked' : '' }} class="w-4 h-4 text-bisa rounded border-slate-300 focus:ring-bisa">
                    <span>Aktifkan kuis ini agar dapat dikerjakan siswa</span>
                </label>
            </div>

            <div class="pt-6 border-t border-slate-100 dark:border-white/10 flex justify-end gap-3">
                <a href="{{ route('admin.quizzes.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-bisa hover:bg-bisa-dark text-white text-xs font-bold transition shadow-md shadow-bisa/20">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function quizQuestionPicker(initialIds) {
        return {
            qSearch: '',
            selectedCount: initialIds.length,
            init() { this.recount(); },
            recount() {
                this.selectedCount = this.$root.querySelectorAll('input[name="questions[]"]:checked').length;
            },
            toggleVisible(state) {
                this.$root.querySelectorAll('.question-pick-row').forEach(row => {
                    if (row.style.display !== 'none') {
                        const cb = row.querySelector('input[type="checkbox"]');
                        if (cb) cb.checked = state;
                    }
                });
                this.recount();
            }
        };
    }
</script>
@endpush
@endsection
