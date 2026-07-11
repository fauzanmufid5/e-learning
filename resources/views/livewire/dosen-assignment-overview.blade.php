<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Kelola Tugas</h1>
            <p class="text-sm text-slate-500 mt-1">Semua tugas di mata kuliah yang Anda ampu</p>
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
                    <span class="badge-primary">{{ $course['total_assignments'] }} tugas</span>
                    <a href="{{ route('assignments.create', $course['id']) }}" wire:navigate class="btn-ghost btn-xs text-green-600">+ Buat</a>
                    <a href="{{ route('assignments.index', $course['id']) }}" wire:navigate class="btn-ghost btn-xs text-primary-600">Lihat Semua</a>
                </div>
            </div>

            @if($course['assignments']->count() > 0)
            <div class="space-y-3">
                @foreach($course['assignments'] as $assignment)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl hover:bg-slate-100 transition">
                    <div>
                        <h4 class="text-sm font-semibold text-slate-800">{{ $assignment->title }}</h4>
                        <div class="flex items-center gap-3 mt-1">
                            <span class="text-xs text-slate-400">
                                Deadline: {{ $assignment->deadline ? $assignment->deadline->format('d M Y H:i') : 'Tidak ada' }}
                            </span>
                            <span class="badge-primary text-[10px]">Maks: {{ $assignment->max_score }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-xs text-slate-500 text-right">
                            <span class="font-semibold text-slate-700">{{ $assignment->graded_count ?? 0 }}</span>/{{ $assignment->submissions_count ?? 0 }} dinilai
                        </div>
                        <a href="{{ route('submissions.index', [$course['id'], $assignment->id]) }}" wire:navigate
                           class="btn-primary btn-xs">Nilai</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-400 text-center py-4">Belum ada tugas</p>
            @endif
        </div>
        @empty
        <div class="card p-12 text-center">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <p class="text-sm text-slate-400">Belum ada mata kuliah yang diampu</p>
        </div>
        @endforelse
    </div>
</div>
