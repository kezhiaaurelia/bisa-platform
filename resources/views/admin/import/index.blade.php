@extends('layouts.admin')

@section('title', 'Import Soal Excel / CSV — BISA')
@section('page_title', 'Import Soal Massal')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in-up" x-data="csvImporter()">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-charcoal-dark dark:text-white">Import Soal Massal (XLSX / CSV)</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Unggah berkas spreadsheet CSV untuk memasukkan puluhan hingga ratusan soal sekaligus.</p>
        </div>
        <a href="{{ route('admin.questions.index') }}" class="text-xs font-bold text-slate-500 hover:text-bisa inline-flex items-center gap-1">
            <i class="bi bi-arrow-left"></i> Bank Soal
        </a>a
    </div>

    {{-- Line-by-line Validation Errors --}}
    @if(session('import_errors'))
        <div class="p-6 bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/40 rounded-2xl text-xs text-rose-900 dark:text-rose-200 space-y-3">
            <div class="flex items-center gap-2 font-black text-sm text-rose-600 dark:text-rose-400">
                <i class="bi bi-exclamation-octagon-fill"></i>
                <span>Terjadi Kesalahan Validasi Data Import</span>
            </div>
            <p class="text-slate-600 dark:text-slate-300">Sistem membatalkan proses impor otomatis agar tidak ada data tidak valid yang tersimpan. Perbaiki baris berikut:</p>
            <div class="max-h-60 overflow-y-auto space-y-1.5 p-3 bg-white dark:bg-[#161922] rounded-xl border border-rose-200 dark:border-rose-800/30 font-mono text-[11px]">
                @foreach(session('import_errors') as $err)
                    <div class="flex items-start gap-2 text-rose-600 dark:text-rose-400">
                        <span>•</span>
                        <span>{{ $err }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Template Download Card --}}
    <div class="bg-white dark:bg-[#161922] p-6 rounded-2xl border border-slate-200/80 dark:border-white/10 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <span class="w-11 h-11 rounded-2xl bg-bisa-50 dark:bg-bisa-950/40 text-bisa flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-file-earmark-spreadsheet"></i>
            </span>
            <div>
                <h3 class="font-extrabold text-sm text-charcoal-dark dark:text-white">Unduh Format Template Import</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Gunakan kolom standar BISA agar validasi baris berjalan tanpa galat.</p>
            </div>
        </div>
        <a href="{{ route('admin.import.template') }}"
           class="px-5 py-2.5 bg-bisa hover:bg-bisa-dark text-white font-bold text-xs rounded-xl transition shadow-md shadow-bisa/20 inline-flex items-center gap-2 shrink-0">
            <i class="bi bi-download"></i>
            <span>Unduh Template CSV</span>
        </a>
    </div>

    {{-- Interactive Dropzone Upload Form --}}
    <div class="bg-white dark:bg-[#161922] rounded-2xl p-6 sm:p-8 border border-slate-200/80 dark:border-white/10 shadow-xs">
        <form action="{{ route('admin.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">
                    Pilih / Tarik File Spreadsheet (.csv)
                </label>

                <div @dragover.prevent="dragging = true"
                     @dragleave.prevent="dragging = false"
                     @drop.prevent="handleDrop($event)"
                     @click="$refs.fileInput.click()"
                     :class="dragging ? 'border-bisa bg-bisa-50/40 dark:bg-bisa-950/20' : 'border-slate-200 dark:border-white/15 hover:border-bisa'"
                     class="p-8 border-2 border-dashed rounded-2xl text-center cursor-pointer transition">
                    <input x-ref="fileInput" type="file" name="file" id="file" required accept=".csv,.txt"
                           @change="handleFile($event.target.files[0])" class="hidden">

                    <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-white/5 text-bisa flex items-center justify-center text-2xl mx-auto mb-3">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                    </div>

                    <template x-if="!fileName">
                        <div>
                            <div class="text-sm font-bold text-charcoal-dark dark:text-white">Klik untuk memilih file atau tarik file ke area ini</div>
                            <div class="text-xs text-slate-400 mt-1">Mendukung format .csv atau .txt hasil ekspor Microsoft Excel</div>
                        </div>
                    </template>

                    <template x-if="fileName">
                        <div class="space-y-1">
                            <div class="text-sm font-black text-emerald-600 dark:text-emerald-400" x-text="fileName"></div>
                            <div class="text-xs text-slate-400" x-text="fileInfo"></div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Live Client-side CSV Preview --}}
            <div x-show="previewRows.length > 0" x-cloak class="space-y-2">
                <div class="flex items-center justify-between text-xs font-bold text-charcoal-dark dark:text-white">
                    <span><i class="bi bi-table text-bisa"></i> Pratinjau Baris Pertama File (<span x-text="totalLines"></span> baris data terdeteksi)</span>
                    <span class="text-[11px] font-semibold" :class="headerValid ? 'text-emerald-600' : 'text-rose-500'"
                          x-text="headerValid ? '✓ Header Kolom Sesuai' : '⚠ Periksa Urutan Kolom Header'"></span>
                </div>
                <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-white/10">
                    <table class="w-full text-left text-[11px]">
                        <thead class="bg-slate-50 dark:bg-white/5 font-mono text-slate-500">
                            <tr>
                                <template x-for="(col, idx) in previewHeaders" :key="idx">
                                    <th class="p-2.5 border-b border-slate-200 dark:border-white/10 whitespace-nowrap" x-text="col"></th>
                                </template>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                            <template x-for="(row, rIdx) in previewRows" :key="rIdx">
                                <tr>
                                    <template x-for="(cell, cIdx) in row" :key="cIdx">
                                        <td class="p-2.5 text-slate-600 dark:text-slate-300 max-w-[160px] truncate" x-text="cell"></td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="p-4 bg-slate-50 dark:bg-white/5 rounded-2xl text-[11px] text-slate-500 dark:text-slate-400 space-y-2">
                <div class="font-bold text-charcoal-dark dark:text-white uppercase tracking-wider text-[10px]">Struktur Kolom Wajib Template:</div>
                <div class="flex flex-wrap gap-1.5 font-mono text-[10px]">
                    @foreach(['category', 'subject', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'option_e', 'correct_answer', 'explanation', 'difficulty'] as $col)
                        <span class="bg-white dark:bg-[#1E222D] px-2 py-1 rounded border border-slate-200 dark:border-white/10 {{ $col === 'correct_answer' ? 'text-bisa font-bold' : '' }}">{{ $col }}</span>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-white/10 flex justify-end gap-3">
                <a href="{{ route('admin.questions.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-bisa hover:bg-bisa-dark text-white text-xs font-bold transition shadow-md shadow-bisa/20 inline-flex items-center gap-2">
                    <i class="bi bi-check2-circle"></i>
                    <span>Mulai Proses Import</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function csvImporter() {
        const expected = ['category', 'subject', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'option_e', 'correct_answer', 'explanation', 'difficulty'];
        return {
            dragging: false,
            fileName: '',
            fileInfo: '',
            previewHeaders: [],
            previewRows: [],
            totalLines: 0,
            headerValid: false,

            handleDrop(e) {
                this.dragging = false;
                const file = e.dataTransfer.files[0];
                if (!file) return;
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.fileInput.files = dt.files;
                this.handleFile(file);
            },

            handleFile(file) {
                if (!file) return;
                this.fileName = file.name;
                this.fileInfo = (file.size / 1024).toFixed(1) + ' KB • Siap divalidasi server';

                const reader = new FileReader();
                reader.onload = (ev) => {
                    const text = (ev.target.result || '').replace(/^\uFEFF/, '');
                    const lines = text.split(/\r?\n/).filter(l => l.trim() !== '');
                    if (lines.length === 0) return;
                    const parseRow = (line) => line.split(',').map(v => v.replace(/^"|"$/g, '').trim());
                    this.previewHeaders = parseRow(lines[0]).map(h => h.toLowerCase());
                    this.headerValid = JSON.stringify(this.previewHeaders) === JSON.stringify(expected);
                    this.totalLines = Math.max(0, lines.length - 1);
                    this.previewRows = lines.slice(1, 5).map(parseRow);
                };
                reader.readAsText(file.slice(0, 8192));
            }
        };
    }
</script>
@endpush
@endsection
