<div class="card p-5">
    @if($isDosen)
    <h3 class="section-title mb-5">Progress Kelas</h3>

    <div class="mb-5">
        <div class="flex items-center justify-between mb-1.5">
            <span class="text-xs text-slate-500">Materi Tersedia</span>
            <span class="text-xs font-medium text-slate-600">{{ $totalMaterials }} materi</span>
        </div>
        <div class="progress-bar">
            <div class="progress-fill bg-gradient-to-r from-primary-500 to-primary-400" style="width: {{ $materialProgress }}%"></div>
        </div>
    </div>

    @if(count($students) > 0)
    <div class="space-y-2">
        @foreach($students as $student)
        <div class="p-3 bg-slate-50 rounded-xl">
            <div class="flex items-center justify-between mb-1.5">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-[10px] font-bold">{{ substr($student['name'], 0, 1) }}</div>
                    <span class="text-xs font-medium text-slate-700">{{ $student['name'] }}</span>
                </div>
                <span class="text-[10px] text-slate-400">{{ $student['submitted'] }}/{{ $student['total'] }} tugas</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="progress-bar flex-1">
                    <div class="progress-fill bg-gradient-to-r {{ $student['progress'] >= 80 ? 'from-emerald-500 to-emerald-400' : ($student['progress'] >= 50 ? 'from-amber-500 to-amber-400' : 'from-red-500 to-red-400') }}"
                         style="width: {{ $student['progress'] }}%"></div>
                </div>
                @if($student['avg_score'] !== null)
                <span class="text-[10px] font-bold {{ $student['avg_score'] >= 80 ? 'text-emerald-600' : ($student['avg_score'] >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $student['avg_score'] }}</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-xs text-slate-400 text-center py-4">Belum ada mahasiswa terdaftar</p>
    @endif

    @else
    <h3 class="section-title mb-5">Progress Perkuliahan</h3>

    <div class="space-y-5">
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-slate-500">Materi</span>
                <span class="text-xs font-medium text-slate-600">{{ $totalMaterials }} materi</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill bg-gradient-to-r from-primary-500 to-primary-400" style="width: {{ $materialProgress }}%"></div>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-slate-500">Tugas</span>
                <span class="text-xs font-medium text-slate-600">{{ $submittedAssignments }}/{{ $totalAssignments }}</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill bg-gradient-to-r from-emerald-500 to-emerald-400" style="width: {{ $assignmentProgress }}%"></div>
            </div>
        </div>

        @if($averageScore)
            <div class="pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-500">Rata-rata Nilai</span>
                    <span class="text-sm font-bold {{ $averageScore >= 80 ? 'text-emerald-600' : ($averageScore >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ round($averageScore) }}</span>
                </div>
            </div>
        @endif
    </div>
    @endif
</div>
