<div>
    <div class="mb-5">
        <a href="{{ route('courses.show', $courseId) }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke {{ $course->name }}
        </a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-heading font-bold text-slate-800">Tugas — {{ $course->name }}</h2>
            <p class="text-sm text-slate-500 mt-1">Daftar tugas mata kuliah</p>
        </div>
        @if(Auth::user()->role !== 'mahasiswa')
        <a href="{{ route('assignments.create', $courseId) }}" wire:navigate class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Tugas
        </a>
        @endif
    </div>

    <div class="space-y-4">
        @forelse($assignments as $assignment)
        <div class="card-hover p-5">
            <div class="flex flex-col sm:flex-row justify-between items-start gap-3">
                <div>
                    <h3 class="font-semibold text-slate-800">{{ $assignment->title }}</h3>
                    <div class="flex items-center gap-3 mt-1.5">
                        <span class="text-xs text-slate-400 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Deadline: {{ $assignment->deadline->format('d M Y H:i') }}
                        </span>
                        <span class="badge-primary">Maks: {{ $assignment->max_score }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if(Auth::user()->role === 'mahasiswa')
                        @php $submission = $assignment->submissions->first(); @endphp
                        @if($submission)
                            <span class="badge {{ $submission->score !== null ? 'badge-success' : 'badge-warning' }}">
                                {{ $submission->score !== null ? 'Nilai: '.$submission->score : 'Sudah dikumpul' }}
                            </span>
                        @else
                            <span class="badge-danger">Belum dikumpul</span>
                        @endif
                    @endif
                    <a href="{{ route('assignments.show', [$courseId, $assignment->id]) }}" wire:navigate class="btn-ghost btn-xs">Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="card p-8 text-center">
            <div class="flex flex-col items-center gap-2">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm text-slate-400">Belum ada tugas</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
