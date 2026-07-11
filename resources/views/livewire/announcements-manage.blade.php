<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Kelola Pengumuman</h1>
            <p class="text-sm text-slate-500 mt-1">Buat dan kelola pengumuman untuk mahasiswa/dosen</p>
        </div>
        <button wire:click="create" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Pengumuman
        </button>
    </div>

    @if(session('message'))
        <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    @if($showForm)
    <div class="card p-6 mb-6">
        <h3 class="section-title mb-5">{{ $editingId ? 'Edit Pengumuman' : 'Pengumuman Baru' }}</h3>
        <form wire:submit="save">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul</label>
                    <input type="text" wire:model="title" class="input-field" placeholder="Judul pengumuman">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Isi Pengumuman</label>
                    <textarea wire:model="content" rows="4" class="input-field" placeholder="Tulis isi pengumuman..."></textarea>
                    @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tipe</label>
                    <select wire:model="type" class="select-field">
                        <option value="umum">Umum</option>
                        <option value="akademik">Akademik</option>
                        <option value="darurat">Darurat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Target</label>
                    <select wire:model="target_role" class="select-field">
                        <option value="all">Semua</option>
                        <option value="dosen">Dosen Saja</option>
                        <option value="mahasiswa">Mahasiswa Saja</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Kuliah <span class="font-normal text-slate-400">(opsional)</span></label>
                    <select wire:model="course_id" class="select-field">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Waktu Terbit</label>
                    <input type="datetime-local" wire:model="published_at" class="input-field">
                </div>
                <div class="col-span-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="is_pinned" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span class="text-sm font-semibold text-slate-700">Sematkan (Pinned)</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary btn-sm">{{ $editingId ? 'Simpan' : 'Terbitkan' }}</button>
                <button type="button" wire:click="resetForm" class="btn-secondary btn-sm">Batal</button>
            </div>
        </form>
    </div>
    @endif

    <div class="space-y-3">
        @forelse($announcements as $item)
            <div class="card p-5 {{ $item->is_pinned ? 'border-primary-300 bg-primary-50/30' : '' }}">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-10 h-10 rounded-full flex items-center justify-center
                        {{ $item->type === 'darurat' ? 'bg-red-100' : ($item->type === 'akademik' ? 'bg-amber-100' : 'bg-primary-100') }}">
                        <svg class="w-5 h-5 {{ $item->type === 'darurat' ? 'text-red-500' : ($item->type === 'akademik' ? 'text-amber-500' : 'text-primary-500') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            @if($item->is_pinned)
                                <span class="badge badge-warning text-xs">Pinned</span>
                            @endif
                            <span class="badge {{ $item->type === 'darurat' ? 'badge-danger' : ($item->type === 'akademik' ? 'badge-warning' : 'badge-info') }} text-xs">
                                {{ ucfirst($item->type) }}
                            </span>
                            @if($item->course)
                                <span class="text-xs text-slate-400">· {{ $item->course->name }}</span>
                            @endif
                        </div>
                        <h3 class="text-white font-semibold">{{ $item->title }}</h3>
                        <p class="text-gray-400 text-sm mt-1">{{ $item->content }}</p>
                        <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                            <span>{{ $item->author->name }}</span>
                            <span>·</span>
                            <span>{{ $item->published_at?->format('d M Y H:i') ?? $item->created_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button wire:click="togglePin({{ $item->id }})" class="btn-ghost btn-xs" title="{{ $item->is_pinned ? 'Unpin' : 'Pin' }}">
                            <svg class="w-4 h-4 {{ $item->is_pinned ? 'text-amber-500' : 'text-slate-400' }}" fill="{{ $item->is_pinned ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                        </button>
                        <button wire:click="edit({{ $item->id }})" class="btn-ghost btn-xs">Edit</button>
                        <button wire:click="delete({{ $item->id }})" wire:confirm="Yakin ingin menghapus pengumuman ini?" class="btn-ghost btn-xs text-red-600 hover:bg-red-50">Hapus</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                <p class="text-slate-400">Belum ada pengumuman</p>
            </div>
        @endforelse
    </div>
</div>
