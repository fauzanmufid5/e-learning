<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-heading font-bold text-slate-800">Mata Kuliah</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola semua mata kuliah yang tersedia</p>
        </div>
        @if(Auth::user()->role !== 'mahasiswa')
        <a href="{{ route('courses.create') }}" wire:navigate class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Mata Kuliah
        </a>
        @endif
    </div>

    <div class="mb-5">
        <div class="relative">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" wire:model.live="search" placeholder="Cari mata kuliah..." class="input-field pl-10">
        </div>
    </div>

    <div class="table-container">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="table-header">
                        <th class="px-4 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">Dosen</th>
                        <th class="px-4 py-3.5">SKS</th>
                        <th class="px-4 py-3.5">Semester</th>
                        <th class="px-4 py-3.5">Peserta</th>
                        <th class="px-4 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($courses as $course)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-3.5 font-medium text-slate-800">{{ $course->code }}</td>
                        <td class="px-4 py-3.5">
                            <span class="font-medium text-slate-800">{{ $course->name }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-slate-500">{{ $course->dosen->name }}</td>
                        <td class="px-4 py-3.5">
                            <span class="badge-primary">{{ $course->credits }} SKS</span>
                        </td>
                        <td class="px-4 py-3.5 text-slate-500">{{ $course->semester }}</td>
                        <td class="px-4 py-3.5 text-slate-500">{{ $course->enrollments->count() }} orang</td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('courses.show', $course->id) }}" wire:navigate class="btn-ghost btn-xs">Detail</a>
                                @if(Auth::user()->role === 'admin' || Auth::user()->id === $course->dosen_id)
                                <button wire:click="deleteCourse({{ $course->id }})" wire:confirm="Yakin ingin menghapus?" class="btn-ghost btn-xs text-red-600 hover:text-red-700 hover:bg-red-50">Hapus</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <p class="text-sm text-slate-400">Belum ada mata kuliah</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $courses->links() }}
    </div>
</div>
