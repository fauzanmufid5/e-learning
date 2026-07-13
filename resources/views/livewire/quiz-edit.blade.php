<div>
    <div class="mb-5">
        <a href="{{ route('quizzes.detail', [$courseId, $quizId]) }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <h2 class="text-2xl font-heading font-bold text-slate-800 mb-6">Edit Quiz — {{ $course->name }}</h2>

    <form wire:submit="save" class="space-y-6">
        <div class="card p-6">
            <h3 class="section-title mb-5">Informasi Quiz</h3>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Quiz</label>
                    <input type="text" wire:model="title" class="input-field">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Durasi (menit)</label>
                    <input type="number" wire:model="duration" class="input-field">
                    @error('duration') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea wire:model="description" rows="2" class="input-field"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mulai</label>
                    <input type="datetime-local" wire:model="start_time" class="input-field">
                    @error('start_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Selesai</label>
                    <input type="datetime-local" wire:model="end_time" class="input-field">
                    @error('end_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="is_active" class="sr-only peer">
                    <div class="w-9 h-5 bg-slate-200 peer-focus:ring-2 peer-focus:ring-primary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-600"></div>
                </label>
                <span class="text-sm font-semibold text-slate-700">Aktif</span>
                <span class="text-xs text-slate-400">(quiz dapat dikerjakan mahasiswa)</span>
            </div>
        </div>

        <div class="card p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="section-title">Soal</h3>
                <button type="button" wire:click="addQuestion" class="btn-success btn-sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Soal
                </button>
            </div>

            @foreach($questions as $index => $q)
            <div class="mb-5 p-5 bg-slate-50 rounded-xl border border-slate-100">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-heading font-bold text-slate-700">
                        Soal {{ $index + 1 }}
                        @if(!empty($q['id']))
                            <span class="text-xs font-normal text-slate-400 ml-1">(existing)</span>
                        @else
                            <span class="text-xs font-normal text-emerald-500 ml-1">(baru)</span>
                        @endif
                    </span>
                    <button type="button" wire:click="removeQuestion({{ $index }})" class="btn-ghost btn-xs text-red-600 hover:bg-red-50">Hapus</button>
                </div>
                <div class="mb-3">
                    <input type="text" wire:model="questions.{{ $index }}.question" class="input-field" placeholder="Pertanyaan">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($q['options'] as $optIndex => $option)
                    <div>
                        <input type="text" wire:model="questions.{{ $index }}.options.{{ $optIndex }}"
                               class="input-field text-xs" placeholder="Opsi {{ chr(65 + $optIndex) }}">
                    </div>
                    @endforeach
                </div>
                <div class="flex items-center gap-4 mt-3">
                    <div>
                        <label class="text-xs font-medium text-slate-600 mr-2">Jawaban benar:</label>
                        <input type="text" wire:model="questions.{{ $index }}.answer" class="input-field text-xs inline-block w-40" placeholder="Teks jawaban benar">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-600 mr-2">Skor:</label>
                        <input type="number" wire:model="questions.{{ $index }}.score" class="input-field text-xs inline-block w-20" value="1">
                    </div>
                </div>
            </div>
            @endforeach

            @if(count($questions) === 0)
            <div class="text-center py-8 text-sm text-slate-400">Belum ada soal. Klik "Tambah Soal" untuk memulai.</div>
            @endif
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('quizzes.detail', [$courseId, $quizId]) }}" wire:navigate class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
