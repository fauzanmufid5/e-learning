<div>
    <div class="mb-6">
        <h1 class="text-2xl font-heading font-bold text-black">Jadwal Mengajar</h1>
        @if($activeSemester)
            <p class="text-sm text-gray-500 mt-1">{{ $activeSemester->name }}</p>
        @endif
    </div>

    @php
        $days = ['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu'];
        $grouped = $schedules->groupBy('day');
    @endphp

    @if($schedules->isEmpty())
        <div class="card p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-gray-400">Belum ada jadwal mengajar</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($days as $dayKey => $dayLabel)
                @if(isset($grouped[$dayKey]) && count($grouped[$dayKey]) > 0)
                <div class="card overflow-hidden">
                    <div class="px-5 py-3 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-black font-heading font-semibold text-sm">{{ $dayLabel }}</h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($grouped[$dayKey] as $schedule)
                            <div class="px-5 py-3.5 flex items-center gap-4 {{ $loop->index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-primary-50/40 transition">
                                <div class="shrink-0 w-16 text-center">
                                    <p class="text-xs font-semibold text-black">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</p>
                                    <p class="text-xs text-gray-400">s/d</p>
                                    <p class="text-xs font-semibold text-black">{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</p>
                                </div>
                                <div class="w-1 h-10 rounded-full bg-primary-500 shrink-0"></div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-black font-semibold text-sm">{{ $schedule->course->name }}</p>
                                    <p class="text-gray-500 text-xs mt-0.5">{{ $schedule->course->code }} · {{ $schedule->course->credits }} SKS</p>
                                </div>
                                <div class="shrink-0 text-right">
                                    @if($schedule->room)
                                        <p class="text-black text-sm font-medium">{{ $schedule->room }}</p>
                                    @endif
                                    @if($schedule->building)
                                        <p class="text-gray-500 text-xs">{{ $schedule->building }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
