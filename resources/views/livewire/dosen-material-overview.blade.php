<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Materi Ajar</h1>
            <p class="text-sm text-slate-500 mt-1">Semua materi ajar di mata kuliah yang Anda ampu</p>
        </div>
    </div>

    <div class="space-y-6">
        @forelse($courses as $course)
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <a href="{{ route('courses.show', $course['id']) }}" wire:navigate
                       class="text-lg font-heading font-bold text-primary-600 hover:text-primary-700 transition">{{ $course['name'] }}</a>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $course['code'] }} · {{ $course['total_modules'] }} modul · {{ $course['total_materials'] }} materi</p>
                </div>
                <a href="{{ route('courses.modules', $course['id']) }}" wire:navigate class="btn-ghost btn-xs text-primary-600">Kelola</a>
            </div>

            @if($course['modules']->count() > 0)
            <div class="space-y-3">
                @foreach($course['modules'] as $module)
                <div class="p-3 bg-slate-50 rounded-xl">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-slate-800">{{ $module->title }}</h4>
                                @if($module->description)
                                <p class="text-xs text-slate-400 mt-0.5">{{ Str::limit($module->description, 80) }}</p>
                                @endif
                            </div>
                        </div>
                        <span class="badge-info text-[10px]">{{ $module->materials->count() }} materi</span>
                    </div>
                    @if($module->materials->count() > 0)
                    <div class="mt-2 ml-10.5 space-y-1">
                        @foreach($module->materials as $material)
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            @if($material->type === 'document')
                                <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            @elseif($material->type === 'video')
                                <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
                            @elseif($material->type === 'link')
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/></svg>
                            @else
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            @endif
                            <span>{{ $material->title }}</span>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-400 text-center py-4">Belum ada modul</p>
            @endif
        </div>
        @empty
        <div class="card p-12 text-center">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <p class="text-sm text-slate-400">Belum ada mata kuliah yang diampu</p>
        </div>
        @endforelse
    </div>
</div>
