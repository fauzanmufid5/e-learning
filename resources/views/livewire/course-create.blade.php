<div>
    <h2 class="text-2xl font-heading font-bold text-slate-800 mb-6">Tambah Mata Kuliah</h2>

    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <form wire:submit="save" class="card p-6 max-w-2xl">
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kode Mata Kuliah</label>
                <input type="text" wire:model="code" class="input-field" placeholder="Contoh: IF101">
                @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Mata Kuliah</label>
                <input type="text" wire:model="name" class="input-field" placeholder="Nama mata kuliah">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea wire:model="description" rows="3" class="input-field"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">SKS</label>
                    <input type="number" wire:model="credits" class="input-field" min="1" max="6">
                    @error('credits') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Semester</label>
                    <input type="text" wire:model="semester" class="input-field" placeholder="Contoh: Ganjil 2025/2026">
                </div>
            </div>

            @if(Auth::user()->role === 'admin')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Dosen Pengampu</label>
                <select wire:model="dosen_id" class="select-field">
                    <option value="">Pilih Dosen</option>
                    @foreach($dosens as $dosen)
                    <option value="{{ $dosen->id }}">{{ $dosen->name }} ({{ $dosen->nidn }})</option>
                    @endforeach
                </select>
                @error('dosen_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            @endif

            <div class="flex justify-end gap-3 pt-3">
                <a href="{{ route('courses.index') }}" wire:navigate class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </div>
    </form>
</div>
