<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Kelola Semester</h1>
            <p class="text-sm text-slate-500 mt-1">Atur semester akademik universitas</p>
        </div>
        <button wire:click="create" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Semester
        </button>
    </div>

    @if(session('message'))
        <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    @if($showForm)
    <div class="card p-6 mb-6">
        <h3 class="section-title mb-5">{{ $editingId ? 'Edit Semester' : 'Tambah Semester Baru' }}</h3>
        <form wire:submit="save">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Semester</label>
                    <input type="text" wire:model="name" class="input-field" placeholder="Contoh: Ganjil 2025/2026">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kode</label>
                    <input type="text" wire:model="code" class="input-field" placeholder="Contoh: 20251">
                    @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Mulai</label>
                    <input type="date" wire:model="start_date" class="input-field">
                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Selesai</label>
                    <input type="date" wire:model="end_date" class="input-field">
                    @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-5 flex gap-2">
                <button type="submit" class="btn-primary btn-sm">{{ $editingId ? 'Simpan' : 'Tambah' }}</button>
                <button type="button" wire:click="resetForm" class="btn-secondary btn-sm">Batal</button>
            </div>
        </form>
    </div>
    @endif

    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="px-4 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Periode</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($semesters as $semester)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3.5">
                                <span class="text-sm font-medium text-slate-800">{{ $semester->name }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-sm text-slate-500">{{ $semester->code }}</td>
                            <td class="px-4 py-3.5 text-sm text-slate-500">
                                {{ $semester->start_date->format('d M Y') }} — {{ $semester->end_date->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3.5">
                                @if($semester->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-1">
                                    @if(!$semester->is_active)
                                        <button wire:click="activate({{ $semester->id }})" class="btn-ghost btn-xs text-emerald-600 hover:bg-emerald-50">Aktifkan</button>
                                    @endif
                                    <button wire:click="edit({{ $semester->id }})" class="btn-ghost btn-xs">Edit</button>
                                    <button wire:click="delete({{ $semester->id }})" wire:confirm="Yakin ingin menghapus semester ini?" class="btn-ghost btn-xs text-red-600 hover:bg-red-50">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-sm text-slate-400">Belum ada data semester.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
