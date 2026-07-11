<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Kelola Kuis</h1>
            <p class="text-sm text-slate-500 mt-1">Semua kuis di mata kuliah yang Anda ampu</p>
        </div>
    </div>

    <div class="space-y-6">
        @forelse($courses as $course)
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <a href="{{ route('courses.show', $course['id']) }}" wire:navigate
                       class="text-lg font-heading font-bold text-primary-600 hover:text-primary-700 transition">{{ $course['name'] }}</a>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $course['code'] }} · {{ $course['total_students'] }} mahasiswa</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="badge-primary">{{ $course['total_quizzes'] }} kuis</span>
                    <a href="{{ route('quizzes.index', $course['id']) }}" wire:navigate class="btn-ghost btn-xs text-primary-600">Lihat Semua</a>
                </div>
            </div>

            @if($course['quizzes']->count() > 0)
            <div class="space-y-3">
                @foreach($course['quizzes'] as $quiz)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl hover:bg-slate-100 transition">
                    <div>
                        <h4 class="text-sm font-semibold text-slate-800">{{ $quiz->title }}</h4>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-xs text-slate-400">
                                {{ $quiz->start_time ? $quiz->start_time->format('d M H:i') : '-' }} - {{ $quiz->end_time ? $quiz->end_time->format('d M H:i') : '-' }}
                            </span>
                            <span class="badge-primary text-[10px]">{{ $quiz->duration }} menit</span>
                            @if($quiz->is_active)
                                <span class="badge-success text-[10px]">Aktif</span>
                            @else
                                <span class="badge-danger text-[10px]">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-xs text-slate-500 text-right">
                            <span class="font-semibold text-slate-700">{{ $quiz->completed_count ?? 0 }}</span>/{{ $quiz->attempts_count ?? 0 }} selesai
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-400 text-center py-4">Belum ada kuis</p>
            @endif
        </div>
        @empty
        <div class="card p-12 text-center">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-slate-400">Belum ada mata kuliah yang diampu</p>
        </div>
        @endforelse
    </div>
</div>
