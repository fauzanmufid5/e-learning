<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Forum Diskusi</h1>
            <p class="text-sm text-slate-500 mt-1">Semua diskusi forum di mata kuliah yang Anda ampu</p>
        </div>
    </div>

    <div class="space-y-6">
        @forelse($courses as $course)
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <a href="{{ route('courses.show', $course['id']) }}" wire:navigate
                       class="text-lg font-heading font-bold text-primary-600 hover:text-primary-700 transition">{{ $course['name'] }}</a>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $course['code'] }} · {{ $course['total_threads'] }} thread · {{ $course['total_replies'] }} balasan</p>
                </div>
                <a href="{{ route('forum.index', $course['id']) }}" wire:navigate class="btn-ghost btn-xs text-primary-600">Lihat Forum</a>
            </div>

            @if($course['threads']->count() > 0)
            <div class="space-y-3">
                @foreach($course['threads'] as $thread)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl hover:bg-slate-100 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 text-xs font-bold">
                            {{ substr($thread->user->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-slate-800">
                                @if($thread->is_pinned)
                                    <svg class="w-3.5 h-3.5 text-amber-500 inline mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/></svg>
                                @endif
                                {{ $thread->title }}
                            </h4>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $thread->user->name }} · {{ $thread->created_at->diffForHumans() }} · {{ $thread->replies->count() }} balasan</p>
                        </div>
                    </div>
                    <a href="{{ route('forum.show', [$course['id'], $thread->id]) }}" wire:navigate class="btn-ghost btn-xs text-primary-600">Buka</a>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-400 text-center py-4">Belum ada diskusi</p>
            @endif
        </div>
        @empty
        <div class="card p-12 text-center">
            <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <p class="text-sm text-slate-400">Belum ada mata kuliah yang diampu</p>
        </div>
        @endforelse
    </div>
</div>
