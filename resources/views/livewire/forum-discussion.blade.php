<div>
    <div class="mb-5">
        <a href="{{ route('forum.index', $courseId) }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Forum
        </a>
    </div>

    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <div class="card p-6 mb-6">
        @if($thread->is_pinned)
        <span class="badge-primary text-[10px] mb-2">Pinned</span>
        @endif
        <h2 class="text-2xl font-heading font-bold text-slate-800 mt-1">{{ $thread->title }}</h2>
        <div class="flex items-center gap-2 mt-2">
            <div class="w-6 h-6 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 text-[10px] font-bold">{{ substr($thread->user->name, 0, 1) }}</div>
            <span class="text-sm text-slate-500">{{ $thread->user->name }} · {{ $thread->created_at->format('d M Y H:i') }}</span>
        </div>
        <div class="mt-4 p-5 bg-slate-50 rounded-xl">
            <p class="text-sm text-slate-700 leading-relaxed">{{ $thread->content }}</p>
        </div>
    </div>

    <div class="space-y-4 mb-6">
        <h3 class="section-title">Balasan ({{ $thread->replies->count() }})</h3>
        @forelse($thread->replies as $reply)
        <div class="card p-5">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 text-xs font-bold flex-shrink-0">{{ substr($reply->user->name, 0, 1) }}</div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-semibold text-slate-700">{{ $reply->user->name }}</span>
                        <span class="text-xs text-slate-400">{{ $reply->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $reply->content }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="card p-8 text-center">
            <p class="text-sm text-slate-400">Belum ada balasan</p>
        </div>
        @endforelse
    </div>

    <div class="card p-6">
        <h3 class="section-title mb-4">Tambah Balasan</h3>
        <div class="space-y-4">
            <textarea wire:model="replyContent" rows="3" class="input-field" placeholder="Tulis balasan..."></textarea>
            @error('replyContent') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            <button wire:click="addReply" class="btn-primary">Kirim Balasan</button>
        </div>
    </div>
</div>
