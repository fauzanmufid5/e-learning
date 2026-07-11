<div>
    <div class="mb-6">
        <h1 class="text-2xl font-heading font-bold text-slate-800">Progress Mahasiswa</h1>
        <p class="text-sm text-slate-500 mt-1">Pantau progres belajar seluruh mahasiswa di mata kuliah Anda</p>
    </div>

    <div class="space-y-6">
        @forelse($courseProgress as $cp)
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <a href="{{ route('courses.show', $cp['course']->id) }}" wire:navigate
                       class="text-lg font-heading font-bold text-primary-600 hover:text-primary-700 transition">{{ $cp['course']->name }}</a>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $cp['course']->code }} · {{ $cp['total_materials'] }} materi · {{ $cp['total_assignments'] }} tugas</p>
                </div>
                <span class="badge-primary">{{ count($cp['students']) }} mahasiswa</span>
            </div>

            @if(count($cp['students']) > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="table-header">
                            <th class="px-4 py-3">Mahasiswa</th>
                            <th class="px-4 py-3">NIM</th>
                            <th class="px-4 py-3 text-center">Tugas Dikumpul</th>
                            <th class="px-4 py-3">Progres</th>
                            <th class="px-4 py-3 text-center">Rata-rata Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($cp['students'] as $student)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">{{ substr($student['name'], 0, 1) }}</div>
                                    <span class="font-medium text-slate-800">{{ $student['name'] }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $student['nim'] }}</td>
                            <td class="px-4 py-3 text-center text-slate-700">{{ $student['submitted'] }}/{{ $student['total'] }}</td>
                            <td class="px-4 py-3 w-48">
                                <div class="flex items-center gap-2.5">
                                    <div class="progress-bar flex-1">
                                        <div class="progress-fill bg-gradient-to-r {{ $student['progress'] >= 80 ? 'from-emerald-500 to-emerald-400' : ($student['progress'] >= 50 ? 'from-amber-500 to-amber-400' : 'from-red-500 to-red-400') }}"
                                             style="width: {{ $student['progress'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-medium text-slate-600 w-10 text-right">{{ $student['progress'] }}%</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($student['avg_score'] !== null)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                        {{ $student['avg_score'] >= 80 ? 'bg-emerald-100 text-emerald-700' : ($student['avg_score'] >= 60 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                        {{ $student['avg_score'] }}
                                    </span>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-sm text-slate-400 text-center py-6">Belum ada mahasiswa terdaftar</p>
            @endif
        </div>
        @empty
        <div class="card p-12 text-center">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-sm text-slate-400">Belum ada mata kuliah yang diampu</p>
        </div>
        @endforelse
    </div>
</div>
