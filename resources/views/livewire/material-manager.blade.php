<div>
    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    @if($showForm)
    <div class="bg-slate-50 rounded-xl p-5 mb-5 border border-primary-100">
        <h4 class="font-semibold text-slate-700 mb-4">{{ $editingMaterialId ? 'Edit Materi' : 'Tambah Materi Baru' }}</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Modul</label>
                <select wire:model="moduleId" class="select-field text-sm">
                    <option value="">Pilih Modul</option>
                    @foreach($modules as $mod)
                    <option value="{{ $mod->id }}">{{ $mod->title }}</option>
                    @endforeach
                </select>
                @error('moduleId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Judul Materi</label>
                <input type="text" wire:model="title" class="input-field" placeholder="Judul materi">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe</label>
                <select wire:model="type" class="select-field text-sm">
                    <option value="document">Dokumen (PDF/DOC/XLS/PPT)</option>
                    <option value="video">Video (MP4/MOV/AVI)</option>
                    <option value="link">Link URL</option>
                    <option value="file">File Lainnya</option>
                </select>
            </div>
            <div>
                @if($type === 'link')
                <label class="block text-xs font-semibold text-slate-600 mb-1">URL</label>
                <input type="url" wire:model="url" class="input-field" placeholder="https://...">
                @else
                <label class="block text-xs font-semibold text-slate-600 mb-1">File <span class="font-normal text-slate-400">(Max 200MB)</span></label>
                <input type="file" wire:model="file" class="input-field text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:text-primary-700 file:text-xs file:font-semibold file:px-3 file:py-1.5 hover:file:bg-primary-100">
                @endif
                @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                @error('url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                <textarea wire:model="description" rows="2" class="input-field" placeholder="Deskripsi materi"></textarea>
            </div>
        </div>
        <div class="mt-4 flex gap-2">
            <button wire:click="save" class="btn-primary btn-sm">{{ $editingMaterialId ? 'Simpan' : 'Tambah' }}</button>
            <button wire:click="$set('showForm', false)" class="btn-secondary btn-sm">Batal</button>
        </div>
    </div>
    @endif

    <div class="space-y-4">
        @foreach($modules as $module)
        <div class="card p-4">
            <div class="flex items-center justify-between">
                <h4 class="font-semibold text-slate-800">{{ $module->title }}</h4>
                @if(Auth::user()->role !== 'mahasiswa')
                <button wire:click="create({{ $module->id }})" class="btn-ghost btn-xs text-primary-600">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Materi
                </button>
                @endif
            </div>
            @if($module->materials->count() > 0)
            <div class="mt-3 space-y-2">
                @foreach($module->materials as $material)
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center p-3 bg-slate-50 rounded-xl gap-2 hover:bg-slate-100 transition">
                    <div class="flex items-center gap-2.5 flex-1 min-w-0">
                        @if($material->type === 'document')
                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        @elseif($material->type === 'video')
                        <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif($material->type === 'link')
                        <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        @else
                        <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        @endif
                        <div class="min-w-0">
                            <span class="text-sm font-medium text-slate-800 truncate block">{{ $material->title }}</span>
                            @if($material->file_size)
                            <span class="text-xs text-slate-400">{{ number_format($material->file_size / 1024, 1) }} KB</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        @if($material->file_path)
                        <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn-ghost btn-xs text-primary-600">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download
                        </a>
                        @elseif($material->url)
                        <a href="{{ $material->url }}" target="_blank" class="btn-ghost btn-xs text-primary-600">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            Buka
                        </a>
                        @endif
                        @if(Auth::user()->role !== 'mahasiswa')
                        <button wire:click="edit({{ $material->id }})" class="btn-ghost btn-xs">Edit</button>
                        <button wire:click="delete({{ $material->id }})" wire:confirm="Hapus materi?" class="btn-ghost btn-xs text-red-600 hover:bg-red-50">Hapus</button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>
