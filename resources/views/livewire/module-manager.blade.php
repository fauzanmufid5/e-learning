<div>
    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <div class="flex items-center justify-between mb-4">
        <h3 class="section-title">Modul Pembelajaran</h3>
        @if(Auth::user()->role !== 'mahasiswa')
        <button wire:click="create" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Modul
        </button>
        @endif
    </div>

    @if($showForm)
    <div class="bg-slate-50 rounded-xl p-5 mb-4 border border-slate-200">
        <h4 class="font-semibold text-slate-700 mb-4">{{ $editingModuleId ? 'Edit Modul' : 'Tambah Modul Baru' }}</h4>
        <div class="space-y-3">
            <div>
                <input type="text" wire:model="title" class="input-field" placeholder="Judul modul">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <textarea wire:model="description" rows="2" class="input-field" placeholder="Deskripsi (opsional)"></textarea>
            </div>
            <div class="flex gap-2">
                <button wire:click="save" class="btn-primary btn-sm">Simpan</button>
                <button wire:click="$set('showForm', false)" class="btn-secondary btn-sm">Batal</button>
            </div>
        </div>
    </div>
    @endif

    <div class="space-y-3">
        @forelse($course->modules as $module)
        <div class="card-hover p-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-primary-100 flex items-center justify-center text-primary-600">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <h4 class="font-semibold text-slate-800">{{ $module->title }}</h4>
                    </div>
                    @if($module->description)
                    <p class="text-sm text-slate-500 mt-1 ml-9">{{ $module->description }}</p>
                    @endif
                    <p class="text-xs text-slate-400 mt-1 ml-9">{{ $module->materials->count() }} materi</p>
                </div>
                @if(Auth::user()->role !== 'mahasiswa')
                <div class="flex gap-1 flex-shrink-0">
                    <button wire:click="edit({{ $module->id }})" class="btn-ghost btn-xs">Edit</button>
                    <button wire:click="delete({{ $module->id }})" wire:confirm="Yakin hapus modul?" class="btn-ghost btn-xs text-red-600 hover:bg-red-50">Hapus</button>
                </div>
                @endif
            </div>
            @if($module->materials->count() > 0)
            <ul class="mt-3 ml-9 space-y-1">
                @foreach($module->materials as $material)
                <li class="flex items-center gap-1.5 text-sm text-slate-500">
                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                    {{ $material->title }}
                </li>
                @endforeach
            </ul>
            @endif
        </div>
        @empty
        <p class="text-sm text-slate-400 text-center py-6">Belum ada modul</p>
        @endforelse
    </div>
</div>
