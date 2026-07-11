<div>
    <div class="mb-5">
        <a href="{{ route('courses.index') }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    <div class="card p-6 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <span class="badge-primary">{{ $course->code }}</span>
                    <span class="badge bg-slate-100 text-slate-600">{{ $course->credits }} SKS</span>
                    <span class="badge bg-slate-100 text-slate-600">Semester {{ $course->semester }}</span>
                </div>
                <h2 class="text-2xl font-heading font-bold text-slate-800">{{ $course->name }}</h2>
                <p class="text-sm text-slate-500 mt-1">Dosen: <span class="font-medium text-slate-700">{{ $course->dosen->name }}</span></p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('assignments.index', $course->id) }}" wire:navigate class="btn-ghost btn-sm bg-orange-50 text-orange-700 hover:bg-orange-100 border border-orange-200">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Tugas
                </a>
                <a href="{{ route('quizzes.index', $course->id) }}" wire:navigate class="btn-ghost btn-sm bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Quiz
                </a>
                <a href="{{ route('forum.index', $course->id) }}" wire:navigate class="btn-ghost btn-sm bg-purple-50 text-purple-700 hover:bg-purple-100 border border-purple-200">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Forum
                </a>
            </div>
        </div>
        @if($course->description)
        <div class="mt-4 p-4 bg-slate-50 rounded-xl text-sm text-slate-600 leading-relaxed">{{ $course->description }}</div>
        @endif
    </div>

    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-error mb-4">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <h3 class="section-title mb-5">Modul Pembelajaran</h3>
                @forelse($course->modules as $module)
                <div class="mb-4 p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <h4 class="font-semibold text-slate-800">{{ $module->title }}</h4>
                    @if($module->description)
                    <p class="text-sm text-slate-500 mt-1">{{ $module->description }}</p>
                    @endif
                    @if($module->materials->count() > 0)
                    <ul class="mt-3 space-y-1.5">
                        @foreach($module->materials as $material)
                        <li class="flex items-center text-sm gap-2">
                            @if($material->type === 'document')
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            @elseif($material->type === 'video')
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($material->type === 'link')
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            @else
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            @endif
                            @if($material->file_path)
                            <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="text-primary-600 hover:text-primary-700 hover:underline">{{ $material->title }}</a>
                            @elseif($material->url)
                            <a href="{{ $material->url }}" target="_blank" class="text-primary-600 hover:text-primary-700 hover:underline">{{ $material->title }}</a>
                            @else
                            <span class="text-slate-600">{{ $material->title }}</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @empty
                <p class="text-sm text-slate-400 text-center py-8">Belum ada modul</p>
                @endforelse
            </div>

            @if(Auth::user()->role !== 'mahasiswa')
            <div class="card p-6">
                <h3 class="section-title mb-5">Manage Materi</h3>
                @livewire('module-manager', ['courseId' => $course->id], key('module-' . $course->id))
                @livewire('material-manager', ['courseId' => $course->id], key('material-' . $course->id))
            </div>
            @endif
        </div>

        <div class="space-y-6">
            @if($progress)
                <div class="card p-6">
                    <h3 class="section-title mb-5">Progress Saya</h3>
                    <div class="space-y-5">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs text-slate-500">Tugas</span>
                                <span class="text-xs font-medium text-slate-600">{{ $progress['submittedAssignments'] }}/{{ $progress['totalAssignments'] }}</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill bg-gradient-to-r from-emerald-500 to-emerald-400" style="width: {{ $progress['assignmentPercentage'] }}%"></div>
                            </div>
                        </div>
                        @if($progress['avgScore'])
                        <div class="pt-3 border-t border-slate-100">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-slate-500">Rata-rata Nilai</span>
                                <span class="text-sm font-bold {{ $progress['avgScore'] >= 80 ? 'text-emerald-600' : ($progress['avgScore'] >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $progress['avgScore'] }}</span>
                            </div>
                        </div>
                        @endif
                        <p class="text-xs text-slate-400">{{ $progress['totalMaterials'] }} materi tersedia</p>
                    </div>
                </div>
            @endif

            <div class="card p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="section-title">Peserta</h3>
                    <span class="badge-primary">{{ $course->enrollments->count() }} orang</span>
                </div>
                <div class="space-y-2">
                    @foreach($course->enrollments as $enrollment)
                    <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">{{ substr($enrollment->user->name, 0, 1) }}</div>
                            <div>
                                <span class="text-sm font-medium text-slate-700">{{ $enrollment->user->name }}</span>
                                <span class="text-xs text-slate-400 ml-1">({{ $enrollment->user->nim ?? '-' }})</span>
                            </div>
                        </div>
                        @if(Auth::user()->role !== 'mahasiswa' || $enrollment->user_id === Auth::id())
                        <button wire:click="removeStudent({{ $enrollment->id }})" wire:confirm="Hapus peserta?" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded-lg hover:bg-red-50 transition">Hapus</button>
                        @endif
                    </div>
                    @endforeach
                </div>

                @if(Auth::user()->role !== 'mahasiswa')
                <div class="mt-5 pt-5 border-t border-slate-100">
                    <h4 class="text-sm font-semibold text-slate-700 mb-3">Tambah Peserta</h4>
                    <div class="space-y-3">
                        <select wire:model="selectedUserId" class="select-field">
                            <option value="">Pilih Mahasiswa</option>
                            @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->nim }})</option>
                            @endforeach
                        </select>
                        @error('selectedUserId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        <button wire:click="enrollStudent" class="btn-primary w-full btn-sm">Tambah</button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
