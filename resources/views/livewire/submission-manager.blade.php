<div>
    <div class="mb-5">
        <a href="{{ route('assignments.show', [$courseId, $assignmentId]) }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <div class="card p-6 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
            <div>
                <h2 class="text-xl font-heading font-bold text-slate-800">{{ $assignment->title }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">Penilaian Tugas · Maks: <span class="font-semibold text-slate-700">{{ $maxScore }}</span></p>
            </div>
            <div class="flex items-center gap-5 text-sm">
                <span class="text-slate-500">Dinilai: <strong class="text-slate-700">{{ $gradedCount }}</strong>/<span class="text-slate-400">{{ $totalCount }}</span></span>
                @if($averageScore)
                <span class="text-slate-500">Rata-rata: <strong class="text-primary-600">{{ round($averageScore) }}</strong></span>
                @endif
            </div>
        </div>
    </div>

    @if(count($submissions) > 0)
    <div class="table-container">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="table-header">
                        <th class="px-4 py-3.5">No</th>
                        <th class="px-4 py-3.5">Mahasiswa</th>
                        <th class="px-4 py-3.5">NIM</th>
                        <th class="px-4 py-3.5">Waktu Kumpul</th>
                        <th class="px-4 py-3.5">File</th>
                        <th class="px-4 py-3.5">Catatan</th>
                        <th class="px-4 py-3.5">Nilai</th>
                        <th class="px-4 py-3.5">Feedback</th>
                        <th class="px-4 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($submissions as $index => $submission)
                    <tr class="hover:bg-slate-50 transition {{ $submission->score !== null ? 'bg-emerald-50/30' : '' }}">
                        <td class="px-4 py-3 text-slate-500">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">{{ substr($submission->user->name, 0, 1) }}</div>
                                <span class="font-medium text-slate-800">{{ $submission->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $submission->user->nim ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $submission->submitted_at->format('d M H:i') }}</td>
                        <td class="px-4 py-3">
                            @if($submission->file_path)
                            <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-primary-600 hover:text-primary-700 text-xs font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download
                            </a>
                            @else
                            <span class="text-slate-300">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 max-w-[120px] truncate text-slate-400 text-xs">{{ $submission->notes ?? '-' }}</td>
                        <td class="px-4 py-3 w-20">
                            <input type="number" wire:model="scores.{{ $submission->id }}"
                                   class="input-field text-xs px-2 py-1.5"
                                   placeholder="0-{{ $maxScore }}" min="0" max="{{ $maxScore }}" step="0.5">
                        </td>
                        <td class="px-4 py-3">
                            <textarea wire:model="feedbacks.{{ $submission->id }}" rows="2" class="input-field text-xs px-2 py-1.5 w-32" placeholder="Feedback..."></textarea>
                        </td>
                        <td class="px-4 py-3">
                            <button wire:click="saveGrade({{ $submission->id }})"
                                    class="btn-sm {{ $submission->score !== null ? 'btn-success' : 'btn-primary' }} whitespace-nowrap">
                                {{ $submission->score !== null ? 'Update' : 'Nilai' }}
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <button wire:click="exportGrades" class="btn-success btn-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export CSV
            </button>
            <button wire:click="saveAllGrades" class="btn-primary btn-sm">Simpan Semua Nilai</button>
        </div>
    </div>
    @else
    <div class="card p-10 text-center">
        <div class="flex flex-col items-center gap-3">
            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-sm text-slate-400">Belum ada pengumpulan tugas</p>
        </div>
    </div>
    @endif
</div>
