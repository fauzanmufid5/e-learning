<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-white">Aktivitas Terkini</h2>
    </div>

    <div class="relative">
        <div class="absolute left-5 top-0 bottom-0 w-px bg-gradient-to-b from-primary-500/50 via-primary-500/20 to-transparent"></div>

        <div class="space-y-6">
            @forelse($activities as $activity)
                <div class="relative flex items-start gap-4 group">
                    <div class="shrink-0 relative z-10 w-10 h-10 rounded-full bg-gradient-to-br
                        @switch($activity['color'])
                            @case('primary') from-primary-500 to-purple-600 @break
                            @case('emerald') from-emerald-500 to-teal-600 @break
                            @case('amber') from-amber-500 to-orange-600 @break
                            @case('orange') from-orange-500 to-red-600 @break
                            @default from-gray-500 to-gray-600
                        @endswitch
                        flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @switch($activity['icon'])
                                @case('document')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    @break
                                @case('chat')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    @break
                                @case('check')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    @break
                                @case('pencil')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    @break
                            @endswitch
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0 bg-white/5 backdrop-blur-sm rounded-xl border border-white/10 p-4
                        hover:border-{{ $activity['color'] }}-500/50 transition-all duration-300">
                        <p class="text-white text-sm">{{ $activity['text'] }}</p>
                        <div class="flex items-center gap-3 mt-2 text-xs text-gray-500">
                            @if($activity['course'] ?? false)
                                <span>{{ $activity['course'] }}</span>
                                <span>•</span>
                            @endif
                            <span>{{ $activity['time'] instanceof \Carbon\Carbon ? $activity['time']->diffForHumans() : ($activity['time'] ? \Carbon\Carbon::parse($activity['time'])->diffForHumans() : '-') }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-gray-400">Belum ada aktivitas</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
