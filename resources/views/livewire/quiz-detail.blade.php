<div>
    <div class="mb-5">
        <a href="{{ route('quizzes.index', $courseId) }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Quiz
        </a>
    </div>

    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <div class="card p-6 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-heading font-bold text-slate-800">{{ $quiz->title }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">{{ $quiz->description }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('quizzes.edit', [$courseId, $quizId]) }}" wire:navigate class="btn-primary btn-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Quiz
                </a>
                <button wire:click="deleteQuiz" wire:confirm="Yakin ingin menghapus quiz ini beserta semua soalnya?" class="btn-danger btn-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="card p-4 text-center">
            <p class="text-xs text-slate-500 mb-1">Total Soal</p>
            <p class="text-xl font-heading font-bold text-slate-800">{{ $stats['total'] }}</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-xs text-slate-500 mb-1">Total Skor</p>
            <p class="text-xl font-heading font-bold text-slate-800">{{ $stats['totalScore'] }}</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-xs text-slate-500 mb-1">Pencobaan</p>
            <p class="text-xl font-heading font-bold text-slate-800">{{ $stats['totalAttempts'] }}</p>
        </div>
        <div class="card p-4 text-center">
            <p class="text-xs text-slate-500 mb-1">Rata-rata Nilai</p>
            <p class="text-xl font-heading font-bold text-slate-800">{{ $stats['averageScore'] }}</p>
        </div>
    </div>

    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-heading font-bold text-slate-800">Daftar Soal</h3>
        <span class="text-sm text-slate-500">{{ $quiz->duration }} menit | {{ $quiz->start_time->format('d M Y H:i') }} — {{ $quiz->end_time->format('d M Y H:i') }}</span>
    </div>

    <div class="space-y-4">
        @foreach($questions as $index => $q)
        <div class="card overflow-hidden">
            <div class="px-6 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <span class="font-heading font-bold text-slate-700">Soal {{ $index + 1 }}</span>
                <div class="flex items-center gap-2">
                    <span class="text-xs px-2 py-0.5 rounded-full bg-slate-200 text-slate-600">{{ $q['type'] }}</span>
                    <span class="text-xs font-medium text-slate-500">{{ $q['score'] }} poin</span>
                </div>
            </div>
            <div class="p-6">
                <p class="text-slate-800 font-medium mb-4">{{ $q['question'] }}</p>

                @if($q['options'])
                <div class="space-y-2">
                    @foreach($q['options'] as $optIndex => $option)
                    @php
                        $isCorrect = strtolower(trim($option)) === strtolower(trim($q['answer']));
                    @endphp
                    <div class="flex items-center p-3 rounded-xl border {{ $isCorrect ? 'border-emerald-300 bg-emerald-50' : 'border-slate-100 bg-slate-50' }}">
                        <div class="w-6 h-6 rounded-full border-2 flex-shrink-0 flex items-center justify-center mr-3
                            {{ $isCorrect ? 'border-emerald-500 bg-emerald-500' : 'border-slate-300' }}">
                            @if($isCorrect)
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </div>
                        <span class="text-sm {{ $isCorrect ? 'text-emerald-800 font-semibold' : 'text-slate-500' }}">
                            {{ chr(65 + $optIndex) }}. {{ $option }}
                        </span>
                        @if($isCorrect)
                            <span class="ml-auto text-xs font-semibold text-emerald-600 bg-emerald-100 px-2 py-0.5 rounded-full">Jawaban Benar</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50">
                    <p class="text-xs font-medium text-emerald-600 mb-1">Jawaban Benar:</p>
                    <p class="text-sm text-emerald-800 font-semibold">{{ $q['answer'] }}</p>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
