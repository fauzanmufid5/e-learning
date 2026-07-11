<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-black">Kelola Jadwal</h1>
            <p class="text-sm text-gray-500 mt-1">Atur jadwal kuliah/mengajar per mata kuliah</p>
        </div>
        <button wire:click="create" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Jadwal
        </button>
    </div>

    @if(session('message'))
        <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    @if($showForm)
    <div class="card p-6 mb-6">
        <h3 class="section-title mb-5">{{ $editingId ? 'Edit Jadwal' : 'Tambah Jadwal Baru' }}</h3>
        <form wire:submit="save">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-black mb-1.5">Mata Kuliah</label>
                    <select wire:model="course_id" class="select-field">
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                        @endforeach
                    </select>
                    @error('course_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-black mb-1.5">Hari</label>
                    <select wire:model="day" class="select-field">
                        <option value="senin">Senin</option>
                        <option value="selasa">Selasa</option>
                        <option value="rabu">Rabu</option>
                        <option value="kamis">Kamis</option>
                        <option value="jumat">Jumat</option>
                        <option value="sabtu">Sabtu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-black mb-1.5">Semester</label>
                    <select wire:model="semester" class="select-field">
                        <option value="">Pilih Semester</option>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->name }}">{{ $sem->name }}</option>
                        @endforeach
                    </select>
                    @error('semester') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-black mb-1.5">Jam Mulai</label>
                    <input type="time" wire:model="start_time" class="input-field">
                    @error('start_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-black mb-1.5">Jam Selesai</label>
                    <input type="time" wire:model="end_time" class="input-field">
                    @error('end_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-black mb-1.5">Ruang</label>
                    <input type="text" wire:model="room" class="input-field" placeholder="Contoh: R301">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-black mb-1.5">Gedung</label>
                    <input type="text" wire:model="building" class="input-field" placeholder="Contoh: Gedung Teknik">
                </div>
            </div>
            <div class="flex gap-2">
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
                        <th class="px-4 py-3.5">Mata Kuliah</th>
                        <th class="px-4 py-3.5">Hari</th>
                        <th class="px-4 py-3.5">Jam</th>
                        <th class="px-4 py-3.5">Lokasi</th>
                        <th class="px-4 py-3.5">Semester</th>
                        <th class="px-4 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($schedules as $schedule)
                        <tr class="{{ $loop->index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-primary-50/40 transition">
                            <td class="px-4 py-3.5">
                                <p class="text-sm font-medium text-black">{{ $schedule->course->name }}</p>
                                <p class="text-xs text-gray-400">{{ $schedule->course->code }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-sm text-black capitalize">{{ $schedule->day }}</td>
                            <td class="px-4 py-3.5 text-sm text-black">
                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} — {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                            </td>
                            <td class="px-4 py-3.5 text-sm text-black">
                                {{ $schedule->room ?? '-' }}{{ $schedule->building ? ', ' . $schedule->building : '' }}
                            </td>
                            <td class="px-4 py-3.5 text-sm text-gray-500">{{ $schedule->semester }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-1">
                                    <button wire:click="edit({{ $schedule->id }})" class="btn-ghost btn-xs">Edit</button>
                                    <button wire:click="delete({{ $schedule->id }})" wire:confirm="Yakin ingin menghapus jadwal ini?" class="btn-ghost btn-xs text-red-600 hover:bg-red-50">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-gray-400">Belum ada data jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
