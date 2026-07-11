<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">{{ $isDosen ? 'Daftar Mahasiswa' : 'Manajemen User' }}</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $isDosen ? 'Daftar mahasiswa yang terdaftar di sistem' : 'Kelola admin, dosen, dan mahasiswa' }}</p>
        </div>
        @if(!$isDosen)
        <button wire:click="create" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah User
        </button>
        @endif
    </div>

    @if(session('message'))
        <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <div class="table-container">
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input wire:model.live.debounce="search" type="text" placeholder="Cari nama, email, NIM, NIDN..." class="input-field pl-9 text-sm">
            </div>
            <select wire:model.live="role" class="select-field text-sm w-full sm:w-40">
                <option value="">Semua Role</option>
                @if(!$isDosen)
                <option value="admin">Admin</option>
                <option value="dosen">Dosen</option>
                @endif
                <option value="mahasiswa">Mahasiswa</option>
            </select>
        </div>

        @if($showForm && !$isDosen)
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h3 class="text-lg font-heading font-bold text-slate-700 mb-5">{{ $editingUserId ? 'Edit User' : 'Tambah User Baru' }}</h3>
                <form wire:submit="save">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-1">Nama</label>
                            <input wire:model="name" type="text" class="input-field">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-1">Email</label>
                            <input wire:model="email" type="email" class="input-field">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-1">Role</label>
                            <select wire:model="role_input" class="select-field">
                                <option value="admin">Admin</option>
                                <option value="dosen">Dosen</option>
                                <option value="mahasiswa">Mahasiswa</option>
                            </select>
                            @error('role_input') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-1">Password {{ $editingUserId ? '<span class="font-normal text-slate-400">(kosongkan jika tidak diubah)</span>' : '' }}</label>
                            <input wire:model="password" type="password" class="input-field">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-1">NIM <span class="font-normal text-slate-400">(Mahasiswa)</span></label>
                            <input wire:model="nim" type="text" class="input-field">
                            @error('nim') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-1">NIDN <span class="font-normal text-slate-400">(Dosen)</span></label>
                            <input wire:model="nidn" type="text" class="input-field">
                            @error('nidn') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-1">No. Telepon</label>
                            <input wire:model="phone" type="text" class="input-field">
                            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="mt-5 flex gap-2">
                        <button type="submit" class="btn-primary btn-sm">{{ $editingUserId ? 'Simpan' : 'Tambah' }}</button>
                        <button type="button" wire:click="resetForm" class="btn-secondary btn-sm">Batal</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="px-4 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">Email</th>
                        <th class="px-4 py-3.5">Role</th>
                        <th class="px-4 py-3.5">NIM / NIDN</th>
                        <th class="px-4 py-3.5">Telepon</th>
                        @if(!$isDosen)
                        <th class="px-4 py-3.5">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">{{ substr($user->name, 0, 1) }}</div>
                                    <span class="text-sm font-medium text-slate-800">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-sm text-slate-500">{{ $user->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="badge {{ $user->role === 'admin' ? 'badge-purple' : ($user->role === 'dosen' ? 'badge-info' : 'badge-success') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-sm text-slate-500">{{ $user->nim ?? $user->nidn ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-sm text-slate-500">{{ $user->phone ?? '-' }}</td>
                            @if(!$isDosen)
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-1">
                                    <button wire:click="edit({{ $user->id }})" class="btn-ghost btn-xs">Edit</button>
                                    <button wire:click="delete({{ $user->id }})" wire:confirm="Yakin ingin menghapus user ini?" class="btn-ghost btn-xs text-red-600 hover:bg-red-50">Hapus</button>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
</div>
