<div>
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('assignments.index', $courseId) }}" class="link-back">
            ← Kembali ke Daftar Tugas
        </a>
        <h1 class="section-title mt-2">Buat Tugas Baru</h1>
        <p class="text-gray-500 text-sm mt-1">{{ $course->name }} ({{ $course->code }})</p>
    </div>

    {{-- Form --}}
    <div class="card p-6">
        <form wire:submit="save" class="space-y-6">

            {{-- Title --}}
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Judul Tugas <span class="text-red-500">*</span></label>
                <input
                    type="text"
                    id="title"
                    wire:model="title"
                    class="input-field"
                    placeholder="Contoh: Tugas Analisis Kasus BAB 3"
                >
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi / Soal <span class="text-red-500">*</span></label>
                <textarea
                    id="description"
                    wire:model="description"
                    class="input-field"
                    rows="8"
                    placeholder="Tuliskan instruksi atau soal tugas di sini..."
                ></textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deadline & Max Score --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="deadline" class="block text-sm font-semibold text-gray-700 mb-1">Batas Pengumpulan <span class="text-red-500">*</span></label>
                    <input
                        type="datetime-local"
                        id="deadline"
                        wire:model="deadline"
                        class="input-field"
                    >
                    @error('deadline')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="max_score" class="block text-sm font-semibold text-gray-700 mb-1">Nilai Maksimum <span class="text-red-500">*</span></label>
                    <input
                        type="number"
                        id="max_score"
                        wire:model="max_score"
                        class="input-field"
                        min="1"
                        max="1000"
                    >
                    @error('max_score')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- File Upload --}}
            <div>
                <label for="file" class="block text-sm font-semibold text-gray-700 mb-1">Lampiran Soal (Opsional)</label>
                <input
                    type="file"
                    id="file"
                    wire:model="file"
                    class="input-field"
                    accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar,.jpg,.jpeg,.png"
                >
                <p class="text-gray-400 text-xs mt-1">Format: PDF, Word, Excel, PPT, ZIP, atau gambar. Maks 20MB.</p>
                @error('file')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                @if($file)
                    <div class="mt-2 flex items-center gap-2 text-sm text-green-600">
                        <span>{{ $file->getClientOriginalName() }}</span>
                        <button type="button" wire:click="$set('file', null)" class="text-red-400 hover:text-red-600">✕</button>
                    </div>
                @endif
            </div>

            {{-- Submit --}}
            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('assignments.index', $courseId) }}" class="btn-secondary">Batal</a>
                <button
                    type="submit"
                    class="btn-primary"
                    wire:loading.attr="disabled"
                    wire:target="save,file"
                >
                    <span wire:loading.remove wire:target="save">Simpan Tugas</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
            </div>

        </form>
    </div>
</div>
