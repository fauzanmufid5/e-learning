<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-heading font-bold text-white">Pengumuman</h2>
    </div>

    @php
        $typeColors = [
            'umum' => ['bg' => 'bg-primary-500/20', 'text' => 'text-primary-400', 'label' => 'bg-primary-500/10 text-primary-400'],
            'akademik' => ['bg' => 'bg-amber-500/20', 'text' => 'text-amber-400', 'label' => 'bg-amber-500/10 text-amber-400'],
            'darurat' => ['bg' => 'bg-red-500/20', 'text' => 'text-red-400', 'label' => 'bg-red-500/10 text-red-400'],
        ];
    @endphp

    <div class="space-y-4">
        @forelse($announcements as $item)
            @php $colors = $typeColors[$item->type] ?? $typeColors['umum']; @endphp
            <div class="bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-5
                {{ $item->is_pinned ? 'border-primary-500/50 bg-primary-500/5' : '' }}
                hover:border-primary-500/50 transition-all duration-300">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-10 h-10 rounded-full {{ $colors['bg'] }} flex items-center justify-center">
                        <svg class="w-5 h-5 {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            @if($item->is_pinned)
                                <span class="inline-flex items-center gap-1 text-xs font-medium text-amber-400">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                    Pinned
                                </span>
                            @endif
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider {{ $colors['label'] }}">
                                {{ $item->type }}
                            </span>
                            @if($item->course)
                                <span class="text-xs text-slate-500">· {{ $item->course->name }}</span>
                            @endif
                        </div>
                        <h3 class="text-white font-semibold">{{ $item->title }}</h3>
                        <p class="text-gray-400 text-sm mt-1">{{ $item->content }}</p>
                        <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                            <span>{{ $item->author->name }}</span>
                            <span>·</span>
                            <span>{{ $item->published_at?->format('d M Y H:i') ?? $item->created_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                <p class="text-gray-400">Belum ada pengumuman</p>
            </div>
        @endforelse
    </div>
</div>
