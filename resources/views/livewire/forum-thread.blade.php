<div>
    <div class="mb-5">
        <a href="{{ route('courses.show', $courseId) }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-heading font-bold text-slate-800">Forum Diskusi — {{ $course->name }}</h2>
            <p class="text-sm text-slate-500 mt-1">Tanya jawab dan diskusi seputar mata kuliah</p>
        </div>
        <button wire:click="create" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Thread
        </button>
    </div>

    @if($showForm)
    <div class="card p-6 mb-6">
        <h3 class="section-title mb-5">Buat Thread Baru</h3>
        <div class="space-y-4">
            <div>
                <input type="text" wire:model="title" class="input-field" placeholder="Judul thread">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <textarea wire:model="content" rows="4" class="input-field" placeholder="Isi diskusi..."></textarea>
                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-2">
                <button wire:click="save" class="btn-primary">Simpan</button>
                <button wire:click="$set('showForm', false)" class="btn-secondary">Batal</button>
            </div>
        </div>
    </div>
    @endif

    <div class="space-y-4">
        @forelse($threads as $thread)
        <div class="card-hover p-5 {{ $thread->is_pinned ? 'border-l-4 border-primary-500 bg-primary-50/30' : '' }}">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0 flex-1">
                    @if($thread->is_pinned)
                    <span class="badge-primary text-[10px] mb-2">Pinned</span>
                    @endif
                    <h3 class="font-semibold text-slate-800 mt-1">{{ $thread->title }}</h3>
                    <div class="flex items-center gap-3 mt-1.5">
                        <div class="flex items-center gap-1.5">
                            <div class="w-5 h-5 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 text-[9px] font-bold">{{ substr($thread->user->name, 0, 1) }}</div>
                            <span class="text-xs text-slate-400">{{ $thread->user->name }}</span>
                        </div>
                        <span class="text-xs text-slate-400">· {{ $thread->created_at->diffForHumans() }}</span>
                        <span class="text-xs text-slate-400">· {{ $thread->replies->count() }} balasan</span>
                    </div>
                </div>
                <a href="{{ route('forum.show', [$courseId, $thread->id]) }}" wire:navigate class="btn-ghost btn-xs whitespace-nowrap">
                    Buka
                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <p class="text-sm text-slate-500 mt-3 line-clamp-2">{{ $thread->content }}</p>
        </div>
        @empty
        <div class="card p-10 text-center">
            <div class="flex flex-col items-center gap-3">
                <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <p class="text-sm text-slate-400">Belum ada thread diskusi</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
