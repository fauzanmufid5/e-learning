<div>
    <div class="mb-5">
        <a href="{{ route('courses.show', $courseId) }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke {{ $course->name }}
        </a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-heading font-bold text-slate-800">Quiz — {{ $course->name }}</h2>
            <p class="text-sm text-slate-500 mt-1">Daftar quiz yang tersedia</p>
        </div>
        @if(Auth::user()->role !== 'mahasiswa')
        <a href="{{ route('quizzes.create', $courseId) }}" wire:navigate class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Quiz
        </a>
        @endif
    </div>

    <div class="space-y-4">
        @forelse($quizzes as $quiz)
        <div class="card-hover p-5">
            <div class="flex flex-col sm:flex-row justify-between items-start gap-3">
                <div>
                    <h3 class="font-semibold text-slate-800">{{ $quiz->title }}</h3>
                    <div class="flex items-center gap-3 mt-1.5">
                        <span class="text-xs text-slate-400 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $quiz->duration }} menit
                        </span>
                        <span class="text-xs text-slate-400">{{ $quiz->start_time->format('d M H:i') }} - {{ $quiz->end_time->format('d M H:i') }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if(Auth::user()->role === 'mahasiswa')
                        @php $attempt = $quiz->attempts->first(); @endphp
                        @if($attempt)
                            <span class="badge {{ $attempt->score !== null ? 'badge-success' : 'badge-warning' }}">
                                {{ $attempt->score !== null ? 'Nilai: '.$attempt->score : 'Sedang dikerjakan' }}
                            </span>
                        @elseif(now()->between($quiz->start_time, $quiz->end_time))
                            <a href="{{ route('quizzes.take', [$courseId, $quiz->id]) }}" wire:navigate class="btn-success btn-xs">Kerjakan</a>
                        @elseif(now()->lt($quiz->start_time))
                            <span class="text-xs text-slate-400">Belum dimulai</span>
                        @else
                            <span class="badge-danger">Ditutup</span>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="card p-8 text-center">
            <div class="flex flex-col items-center gap-2">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm text-slate-400">Belum ada quiz</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
