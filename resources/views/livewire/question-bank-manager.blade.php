<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Bank Soal</h1>
            <p class="text-sm text-slate-500 mt-1">Kumpulan soal yang bisa digunakan ulang di quiz</p>
        </div>
        <button wire:click="create" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Soal
        </button>
    </div>

    @if(session('message'))
        <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    @if($showForm)
    <div class="card p-6 mb-6">
        <h3 class="section-title mb-5">{{ $editingId ? 'Edit Soal' : 'Tambah Soal Baru' }}</h3>
        <form wire:submit="save">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori</label>
                    <input type="text" wire:model="category" class="input-field" placeholder="Contoh: HTML Dasar">
                    @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Kuliah</label>
                    <select wire:model="course_id" class="select-field">
                        <option value="">Umum (Semua MK)</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pertanyaan</label>
                    <textarea wire:model="question" rows="2" class="input-field" placeholder="Tulis pertanyaan..."></textarea>
                    @error('question') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Opsi Jawaban</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($options as $i => $opt)
                            <input type="text" wire:model="options.{{ $i }}" class="input-field text-sm" placeholder="Opsi {{ chr(65 + $i) }}">
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jawaban Benar</label>
                    <input type="text" wire:model="answer" class="input-field" placeholder="Teks jawaban benar">
                    @error('answer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kesulitan</label>
                    <select wire:model="difficulty" class="select-field">
                        <option value="mudah">Mudah</option>
                        <option value="sedang">Sedang</option>
                        <option value="sulit">Sulit</option>
                    </select>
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
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input wire:model.live.debounce="search" type="text" placeholder="Cari soal..." class="input-field pl-9 text-sm">
            </div>
            <select wire:model.live="filterCourse" class="select-field text-sm w-full sm:w-44">
                <option value="">Semua Mata Kuliah</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="filterDifficulty" class="select-field text-sm w-full sm:w-36">
                <option value="">Semua Level</option>
                <option value="mudah">Mudah</option>
                <option value="sedang">Sedang</option>
                <option value="sulit">Sulit</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="px-4 py-3.5 text-left">Soal</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Mata Kuliah</th>
                        <th class="px-4 py-3.5">Kesulitan</th>
                        <th class="px-4 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($questions as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3.5">
                                <p class="text-sm font-medium text-slate-800 line-clamp-2">{{ $item->question }}</p>
                                @if($item->options)
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @foreach($item->options as $opt)
                                            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-500">{{ $opt }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-sm text-slate-500 text-center">{{ $item->category }}</td>
                            <td class="px-4 py-3.5 text-sm text-slate-500 text-center">{{ $item->course?->name ?? 'Umum' }}</td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="badge {{ $item->difficulty === 'mudah' ? 'badge-success' : ($item->difficulty === 'sulit' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ ucfirst($item->difficulty) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1">
                                    <button wire:click="edit({{ $item->id }})" class="btn-ghost btn-xs">Edit</button>
                                    <button wire:click="delete({{ $item->id }})" wire:confirm="Yakin ingin menghapus soal ini?" class="btn-ghost btn-xs text-red-600 hover:bg-red-50">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-sm text-slate-400">Belum ada soal di bank soal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
