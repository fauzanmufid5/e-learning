<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Penilaian Tugas</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar pengumpulan tugas dari seluruh mata kuliah</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="stat-card bg-white border-slate-100">
            <p class="text-xs font-medium text-slate-500 mb-1">Total Pengumpulan</p>
            <p class="text-2xl font-heading font-bold text-slate-800">{{ $stats['total'] }}</p>
        </div>
        <div class="stat-card bg-white border-emerald-100">
            <p class="text-xs font-medium text-slate-500 mb-1">Sudah Dinilai</p>
            <p class="text-2xl font-heading font-bold text-emerald-600">{{ $stats['graded'] }}</p>
        </div>
        <div class="stat-card bg-white border-amber-100">
            <p class="text-xs font-medium text-slate-500 mb-1">Belum Dinilai</p>
            <p class="text-2xl font-heading font-bold text-amber-600">{{ $stats['ungraded'] }}</p>
        </div>
    </div>

    @if(count($submissions) > 0)
    <div class="table-container">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="table-header">
                        <th class="px-4 py-3.5">Mahasiswa</th>
                        <th class="px-4 py-3.5">Tugas</th>
                        <th class="px-4 py-3.5">Mata Kuliah</th>
                        <th class="px-4 py-3.5">Waktu Kumpul</th>
                        <th class="px-4 py-3.5">File</th>
                        <th class="px-4 py-3.5">Nilai</th>
                        <th class="px-4 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($submissions as $sub)
                    <tr class="hover:bg-slate-50 transition {{ $sub['score'] !== null ? 'bg-emerald-50/30' : '' }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">{{ substr($sub['student'], 0, 1) }}</div>
                                <div>
                                    <span class="font-medium text-slate-800 text-sm">{{ $sub['student'] }}</span>
                                    <span class="block text-xs text-slate-400">{{ $sub['nim'] }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $sub['assignment'] }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ $sub['course'] }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ $sub['submitted_at'] ? $sub['submitted_at']->format('d M Y H:i') : '-' }}</td>
                        <td class="px-4 py-3">
                            @if($sub['file_path'])
                            <a href="{{ asset('storage/' . $sub['file_path']) }}" target="_blank" class="text-primary-600 hover:text-primary-700 text-xs font-medium">
                                Download
                            </a>
                            @else
                            <span class="text-slate-300">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($sub['score'] !== null)
                                <span class="badge-success">{{ $sub['score'] }}/{{ $sub['max_score'] }}</span>
                            @else
                                <span class="badge-warning">Belum dinilai</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('submissions.index', [$sub['course_id'], $sub['assignment_id']]) }}" wire:navigate
                               class="btn-ghost btn-xs {{ $sub['score'] !== null ? 'text-emerald-600' : 'text-primary-600' }}">
                                {{ $sub['score'] !== null ? 'Lihat' : 'Nilai' }}
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card p-12 text-center">
        <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        <p class="text-sm text-slate-400">Belum ada pengumpulan tugas</p>
    </div>
    @endif
</div>
