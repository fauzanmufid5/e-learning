<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-heading font-bold text-slate-800">Kuis Saya</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($quizzes as $quiz)
            <div class="card-hover p-5">
                <div class="flex items-start justify-between mb-3">
                    <h3 class="font-semibold text-slate-800 truncate">{{ $quiz['title'] }}</h3>
                    @if($quiz['is_available'] && !$quiz['attempted'])
                        <span class="shrink-0 badge-success">Aktif</span>
                    @elseif($quiz['submitted'])
                        <span class="shrink-0 badge-info">Selesai</span>
                    @elseif($quiz['attempted'])
                        <span class="shrink-0 badge-warning">Dikerjakan</span>
                    @else
                        <span class="shrink-0 badge bg-slate-100 text-slate-500">Tidak Aktif</span>
                    @endif
                </div>

                <p class="text-sm text-slate-500 mb-3">{{ $quiz['course'] }}</p>

                <div class="space-y-1.5 text-xs text-slate-400 mb-4">
                    @if($quiz['start_time'])
                        <p class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($quiz['start_time'])->format('d M Y H:i') }}
                        </p>
                    @endif
                    @if($quiz['duration'])
                        <p class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Durasi: {{ $quiz['duration'] }} menit
                        </p>
                    @endif
                </div>

                @if($quiz['submitted'])
                <div class="mb-4 p-3 rounded-xl {{ $quiz['score'] >= ($quiz['max_score'] * 0.8) ? 'bg-emerald-50 border border-emerald-100' : ($quiz['score'] >= ($quiz['max_score'] * 0.5) ? 'bg-amber-50 border border-amber-100' : 'bg-red-50 border border-red-100') }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-500">Skor</span>
                        <span class="text-lg font-heading font-bold {{ $quiz['score'] >= ($quiz['max_score'] * 0.8) ? 'text-emerald-700' : ($quiz['score'] >= ($quiz['max_score'] * 0.5) ? 'text-amber-700' : 'text-red-700') }}">{{ $quiz['score'] }}<span class="text-sm font-normal text-slate-400">/{{ $quiz['max_score'] }}</span></span>
                    </div>
                </div>
                @endif

                <div>
                    @if($quiz['is_available'] && !$quiz['attempted'])
                        <a href="{{ route('quizzes.take', [$quiz['course_id'], $quiz['id']]) }}" wire:navigate
                            class="block w-full text-center px-4 py-2.5 rounded-xl text-sm font-medium
                            bg-primary-600 hover:bg-primary-700 text-white transition-all duration-200
                            shadow-lg shadow-primary-500/20">
                            Kerjakan Kuis
                        </a>
                    @elseif($quiz['submitted'])
                        <a href="{{ route('quizzes.review', [$quiz['course_id'], $quiz['id']]) }}" wire:navigate
                            class="block w-full text-center px-4 py-2.5 rounded-xl text-sm font-medium
                            bg-emerald-600 hover:bg-emerald-700 text-white transition-all duration-200
                            shadow-lg shadow-emerald-500/20">
                            <svg class="w-4 h-4 inline-block mr-1.5 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Review Jawaban
                        </a>
                    @elseif($quiz['attempted'] && !$quiz['submitted'])
                        <a href="{{ route('quizzes.take', [$quiz['course_id'], $quiz['id']]) }}" wire:navigate
                            class="block w-full text-center px-4 py-2.5 rounded-xl text-sm font-medium
                            bg-primary-600 hover:bg-primary-700 text-white transition-all duration-200
                            shadow-lg shadow-primary-500/20">
                            Lanjutkan Kuis
                        </a>
                    @else
                        <span class="block w-full text-center px-4 py-2.5 rounded-xl text-sm font-medium
                            bg-slate-100 text-slate-400 cursor-not-allowed">
                            {{ $quiz['unavailable_reason'] ?: 'Belum Tersedia' }}
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-slate-400">Tidak ada kuis ditemukan</p>
            </div>
        @endforelse
    </div>
</div>
