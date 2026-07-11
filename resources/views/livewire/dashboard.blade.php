<div>
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">Selamat datang kembali, <span class="font-semibold text-slate-700">{{ Auth::user()->name }}</span></p>
        </div>
        <div class="hidden sm:block">
            <span class="px-3 py-1.5 bg-primary-50 text-primary-700 text-xs font-semibold rounded-full border border-primary-100">
                {{ ucfirst(Auth::user()->role) }}
            </span>
        </div>
    </div>

    @if(Auth::user()->role === 'admin')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
            <div class="stat-card bg-gradient-to-br from-primary-50 to-white border-primary-100">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-medium text-slate-500">Total Mata Kuliah</p>
                    <div class="w-10 h-10 rounded-xl bg-primary-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-heading font-bold text-primary-700">{{ $totalCourses }}</p>
            </div>
            <div class="stat-card bg-gradient-to-br from-emerald-50 to-white border-emerald-100">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-medium text-slate-500">Total Mahasiswa</p>
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-heading font-bold text-emerald-700">{{ $totalStudents }}</p>
            </div>
            <div class="stat-card bg-gradient-to-br from-amber-50 to-white border-amber-100">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-medium text-slate-500">Total Dosen</p>
                    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-heading font-bold text-amber-700">{{ $totalDosen }}</p>
            </div>
        </div>

        @if($recentSubmissions->count() > 0)
            <div class="card p-6">
                <h2 class="section-title mb-4">Pengumpulan Terbaru</h2>
                <div class="space-y-2">
                    @foreach($recentSubmissions as $sub)
                        <div class="flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">{{ substr($sub->user->name, 0, 1) }}</div>
                                <div>
                                    <p class="text-sm font-medium text-slate-800">{{ $sub->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $sub->assignment->title }} — {{ $sub->assignment->course->name }}</p>
                                </div>
                            </div>
                            <span class="text-xs text-slate-400">{{ $sub->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    @elseif(Auth::user()->role === 'dosen')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
            <div class="stat-card bg-gradient-to-br from-primary-50 to-white border-primary-100">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-medium text-slate-500">Mata Kuliah Saya</p>
                    <div class="w-10 h-10 rounded-xl bg-primary-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-heading font-bold text-primary-700">{{ $myCourses->count() }}</p>
            </div>
            <div class="stat-card bg-gradient-to-br from-emerald-50 to-white border-emerald-100">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-medium text-slate-500">Total Mahasiswa</p>
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-heading font-bold text-emerald-700">{{ $totalStudents }}</p>
            </div>
            <div class="stat-card bg-gradient-to-br from-orange-50 to-white border-orange-100">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-medium text-slate-500">Perlu Dinilai</p>
                    <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-heading font-bold text-orange-700">{{ $recentSubmissions->count() }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="card p-6">
                <h2 class="section-title mb-4">Mata Kuliah Saya</h2>
                <div class="space-y-2">
                    @forelse($myCourses as $course)
                        <a href="{{ route('courses.show', $course->id) }}" wire:navigate class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-primary-50 transition group">
                            <div class="w-9 h-9 rounded-xl bg-white shadow-sm border border-slate-100 flex items-center justify-center text-primary-600 font-bold text-sm group-hover:border-primary-200 group-hover:bg-primary-50 transition">MK</div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-800 group-hover:text-primary-700 transition">{{ $course->name }}</p>
                                <p class="text-xs text-slate-400">{{ $course->code }} · Semester {{ $course->semester }}</p>
                            </div>
                            <svg class="w-4 h-4 text-slate-300 group-hover:text-primary-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-8">Belum ada mata kuliah</p>
                    @endforelse
                </div>
            </div>

            @if($recentSubmissions->count() > 0)
                <div class="card p-6">
                    <h2 class="section-title mb-4">Perlu Dinilai</h2>
                    <div class="space-y-2">
                        @foreach($recentSubmissions as $sub)
                            <a href="{{ route('submissions.index', [$sub->assignment->course_id, $sub->assignment_id]) }}" wire:navigate class="flex items-center justify-between p-3 rounded-xl hover:bg-orange-50 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-orange-100 flex items-center justify-center text-orange-700 text-xs font-bold">{{ substr($sub->user->name, 0, 1) }}</div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-800 group-hover:text-orange-700 transition">{{ $sub->user->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $sub->assignment->title }}</p>
                                    </div>
                                </div>
                                <span class="text-xs text-slate-400">{{ $sub->created_at->diffForHumans() }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-8">
            @foreach($courseProgress as $cp)
                <div class="card-hover p-5">
                    <a href="{{ route('courses.show', $cp['course']->id) }}" wire:navigate class="text-sm font-heading font-bold text-primary-600 hover:text-primary-700 transition">{{ $cp['course']->name }}</a>
                    <p class="text-xs text-slate-400 mt-0.5 mb-4">{{ $cp['course']->dosen->name ?? '-' }}</p>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs text-slate-500">Progress Tugas</span>
                        <span class="text-xs font-medium text-slate-600">{{ $cp['submitted'] }}/{{ $cp['total'] }}</span>
                    </div>
                    <div class="progress-bar mb-3">
                        <div class="progress-fill bg-gradient-to-r from-primary-500 to-primary-400" style="width: {{ $cp['percentage'] }}%"></div>
                    </div>
                    @if($cp['avgScore'])
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-500">Rata-rata nilai</span>
                            <span class="text-sm font-bold {{ $cp['avgScore'] >= 80 ? 'text-emerald-600' : ($cp['avgScore'] >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $cp['avgScore'] }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @if($upcomingAssignments->count() > 0)
                <div class="card p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h2 class="section-title">Tugas Mendatang</h2>
                    </div>
                    <div class="space-y-2">
                        @foreach($upcomingAssignments as $asgn)
                            <a href="{{ route('assignments.show', [$asgn->course_id, $asgn->id]) }}" wire:navigate class="flex items-center justify-between p-3 rounded-xl bg-orange-50/50 hover:bg-orange-50 border border-orange-100/50 transition group">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 group-hover:text-orange-700 transition">{{ $asgn->title }}</p>
                                    <p class="text-xs text-slate-400">{{ $asgn->course->name }}</p>
                                </div>
                                <span class="text-xs font-semibold text-orange-600 bg-orange-100 px-2.5 py-1 rounded-full">{{ $asgn->deadline->diffForHumans() }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($upcomingQuizzes->count() > 0)
                <div class="card p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h2 class="section-title">Quiz Mendatang</h2>
                    </div>
                    <div class="space-y-2">
                        @foreach($upcomingQuizzes as $quiz)
                            <a href="{{ route('quizzes.take', [$quiz->course_id, $quiz->id]) }}" wire:navigate class="flex items-center justify-between p-3 rounded-xl bg-blue-50/50 hover:bg-blue-50 border border-blue-100/50 transition group">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 group-hover:text-blue-700 transition">{{ $quiz->title }}</p>
                                    <p class="text-xs text-slate-400">{{ $quiz->course->name }}</p>
                                </div>
                                <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-2.5 py-1 rounded-full">{{ $quiz->start_time->diffForHumans() }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
