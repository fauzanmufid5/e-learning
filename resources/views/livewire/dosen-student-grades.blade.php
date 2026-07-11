<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Nilai Mahasiswa</h1>
            <p class="text-sm text-slate-500 mt-1">Rekapitulasi nilai seluruh mahasiswa di mata kuliah Anda</p>
        </div>
        @if($overallAverage)
            <div class="px-4 py-2.5 rounded-xl {{ $overallAverage >= 80 ? 'bg-emerald-50 border border-emerald-200' : ($overallAverage >= 60 ? 'bg-amber-50 border border-amber-200' : 'bg-red-50 border border-red-200') }}">
                <span class="text-xs font-medium text-slate-500">Rata-rata Umum</span>
                <p class="text-2xl font-heading font-bold {{ $overallAverage >= 80 ? 'text-emerald-700' : ($overallAverage >= 60 ? 'text-amber-700' : 'text-red-700') }}">{{ $overallAverage }}</p>
            </div>
        @endif
    </div>

    <div class="space-y-6">
        @forelse($courseGrades as $cg)
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <a href="{{ route('courses.show', $cg['course']->id) }}" wire:navigate
                       class="text-lg font-heading font-bold text-primary-600 hover:text-primary-700 transition">{{ $cg['course']->name }}</a>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $cg['course']->code }}</p>
                </div>
                <span class="badge-primary">{{ count($cg['students']) }} mahasiswa</span>
            </div>

            @if(count($cg['students']) > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="table-header">
                            <th class="px-4 py-3">Mahasiswa</th>
                            <th class="px-4 py-3">NIM</th>
                            <th class="px-4 py-3 text-center">Dikumpul</th>
                            <th class="px-4 py-3 text-center">Total Tugas</th>
                            <th class="px-4 py-3 text-center">Rata-rata Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($cg['students'] as $student)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">{{ substr($student['name'], 0, 1) }}</div>
                                    <span class="font-medium text-slate-800">{{ $student['name'] }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $student['nim'] }}</td>
                            <td class="px-4 py-3 text-center text-slate-700">{{ $student['submitted'] }}</td>
                            <td class="px-4 py-3 text-center text-slate-700">{{ $student['total_assignments'] }}</td>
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <p class="text-sm text-slate-400">Belum ada mata kuliah yang diampu</p>
        </div>
        @endforelse
    </div>
</div>
