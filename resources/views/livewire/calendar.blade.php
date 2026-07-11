<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-heading font-bold text-slate-800">Kalender Akademik</h1>
            <p class="text-sm text-slate-500 mt-1">Jadwal deadline tugas dan quiz</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 card p-5">
            <div class="flex items-center justify-between mb-5">
                <button wire:click="goToMonth(-1)" class="p-2 hover:bg-slate-100 rounded-xl transition">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <h2 class="text-lg font-heading font-bold text-slate-800">{{ $monthName }}</h2>
                <button wire:click="goToMonth(1)" class="p-2 hover:bg-slate-100 rounded-xl transition">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            <div class="grid grid-cols-7 gap-1 mb-2">
                @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                    <div class="text-center text-xs font-semibold text-slate-400 py-2">{{ $day }}</div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-1">
                @foreach($days as $day)
                    <button wire:click="selectDate('{{ $day['iso'] }}')"
                            class="aspect-square p-1 rounded-xl text-sm transition-all duration-150
                                {{ $day['isToday'] ? 'bg-primary-600 text-white shadow-lg shadow-primary-500/30' : '' }}
                                {{ !$day['isToday'] && $day['isCurrentMonth'] ? 'hover:bg-slate-100 text-slate-700' : '' }}
                                {{ !$day['isCurrentMonth'] ? 'text-slate-300' : '' }}
                                {{ $day['hasEvents'] && !$day['isToday'] ? 'bg-primary-50 font-semibold text-primary-700' : '' }}">
                        <span class="block text-center text-sm">{{ $day['date'] }}</span>
                        @if($day['hasEvents'])
                            <span class="block text-center mt-0.5"><span class="inline-block w-1.5 h-1.5 rounded-full {{ $day['isToday'] ? 'bg-white' : 'bg-primary-400' }}"></span></span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <div class="card p-5">
            <h3 class="text-sm font-heading font-bold text-slate-700 mb-4">
                {{ $selectedDate ? \Carbon\Carbon::parse($selectedDate)->format('d F Y') : 'Pilih tanggal' }}
            </h3>
            @if($selectedDate && count($selectedEvents) > 0)
                <div class="space-y-3">
                    @foreach($selectedEvents as $event)
                        <a href="{{ $event['url'] }}" wire:navigate class="block p-3 rounded-xl {{ $event['type'] === 'assignment' ? 'bg-orange-50 border border-orange-200' : 'bg-blue-50 border border-blue-200' }} hover:shadow-sm transition">
                            <div class="flex items-center gap-2 mb-1">
                                @if($event['type'] === 'assignment')
                                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                @else
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                                <span class="text-xs font-semibold {{ $event['type'] === 'assignment' ? 'text-orange-700' : 'text-blue-700' }}">
                                    {{ $event['type'] === 'assignment' ? 'Deadline Tugas' : 'Quiz' }}
                                </span>
                            </div>
                            <p class="text-sm font-semibold text-slate-800">{{ $event['title'] }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $event['course'] }} · {{ $event['time'] }}</p>
                        </a>
                    @endforeach
                </div>
            @elseif($selectedDate)
                <p class="text-sm text-slate-400 text-center py-8">Tidak ada jadwal</p>
            @else
                <p class="text-sm text-slate-400 text-center py-8">Klik tanggal untuk melihat jadwal</p>
            @endif
        </div>
    </div>
</div>
