<div>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Nilai & Transkrip</h1>
            <p class="text-sm text-slate-500 mt-1">Ringkasan nilai seluruh mata kuliah</p>
        </div>
        @if($overallAverage)
            <div class="px-4 py-2.5 rounded-xl {{ $overallAverage >= 80 ? 'bg-emerald-50 border border-emerald-200' : ($overallAverage >= 60 ? 'bg-amber-50 border border-amber-200' : 'bg-red-50 border border-red-200') }}">
                <span class="text-xs font-medium text-slate-500">Rata-rata</span>
                <p class="text-2xl font-heading font-bold {{ $overallAverage >= 80 ? 'text-emerald-700' : ($overallAverage >= 60 ? 'text-amber-700' : 'text-red-700') }}">{{ $overallAverage }}</p>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-5">
        @forelse($grades as $g)
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <a href="{{ route('courses.show', $g['course']->id) }}" wire:navigate class="text-base font-heading font-bold text-primary-600 hover:text-primary-700 transition">{{ $g['course']->name }}</a>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $g['course']->code }} · {{ $g['course']->dosen->name ?? '-' }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-500">Progress</span>
                        <p class="text-sm font-bold text-slate-700">{{ $g['submitted'] }}/{{ $g['totalAssignments'] }} tugas</p>
                    </div>
                </div>

                <div class="progress-bar mb-4">
                    <div class="progress-fill bg-gradient-to-r from-primary-500 to-primary-400" style="width: {{ $g['percentage'] }}%"></div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="p-3 rounded-xl bg-slate-50 text-center">
                        <p class="text-xs text-slate-400 mb-1">Total Tugas</p>
                        <p class="text-lg font-heading font-bold text-slate-700">{{ $g['totalAssignments'] }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 text-center">
                        <p class="text-xs text-slate-400 mb-1">Dikumpulkan</p>
                        <p class="text-lg font-heading font-bold text-slate-700">{{ $g['submitted'] }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 text-center">
                        <p class="text-xs text-slate-400 mb-1">Belum Dikumpul</p>
                        <p class="text-lg font-heading font-bold {{ $g['totalAssignments'] - $g['submitted'] > 0 ? 'text-red-600' : 'text-slate-700' }}">{{ $g['totalAssignments'] - $g['submitted'] }}</p>
                    </div>
                    <div class="p-3 rounded-xl {{ $g['avgScore'] ? ($g['avgScore'] >= 80 ? 'bg-emerald-50' : ($g['avgScore'] >= 60 ? 'bg-amber-50' : 'bg-red-50')) : 'bg-slate-50' }} text-center">
                        <p class="text-xs text-slate-400 mb-1">Rata-rata Nilai</p>
                        <p class="text-lg font-heading font-bold {{ $g['avgScore'] ? ($g['avgScore'] >= 80 ? 'text-emerald-700' : ($g['avgScore'] >= 60 ? 'text-amber-700' : 'text-red-700')) : 'text-slate-400' }}">{{ $g['avgScore'] ?? '-' }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-12 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <p class="text-sm text-slate-400">Belum ada data nilai. Mulailah mengerjakan tugas untuk melihat nilai.</p>
            </div>
        @endforelse
    </div>
</div>
