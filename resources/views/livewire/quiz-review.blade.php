<div>
    <div class="mb-5">
        <a href="{{ route('my-quizzes') }}" wire:navigate class="link-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Kuis Saya
        </a>
    </div>

    <div class="card p-6 mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-heading font-bold text-slate-800">{{ $quiz->title }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">Review Hasil Pengerjaan</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-center px-5 py-3 rounded-xl {{ $stats['score'] >= ($stats['max_score'] * 0.8) ? 'bg-emerald-50 border border-emerald-200' : ($stats['score'] >= ($stats['max_score'] * 0.5) ? 'bg-amber-50 border border-amber-200' : 'bg-red-50 border border-red-200') }}">
                    <p class="text-xs font-medium text-slate-500">Skor Anda</p>
                    <p class="text-2xl font-heading font-bold {{ $stats['score'] >= ($stats['max_score'] * 0.8) ? 'text-emerald-700' : ($stats['score'] >= ($stats['max_score'] * 0.5) ? 'text-amber-700' : 'text-red-700') }}">{{ $stats['score'] }}/{{ $stats['max_score'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="card p-4 text-center">
            <p class="text-xs text-slate-500 mb-1">Total Soal</p>
            <p class="text-xl font-heading font-bold text-slate-800">{{ $stats['total'] }}</p>
        </div>
        <div class="card p-4 text-center border-emerald-100">
            <p class="text-xs text-slate-500 mb-1">Benar</p>
            <p class="text-xl font-heading font-bold text-emerald-600">{{ $stats['correct'] }}</p>
        </div>
        <div class="card p-4 text-center border-red-100">
            <p class="text-xs text-slate-500 mb-1">Salah</p>
            <p class="text-xl font-heading font-bold text-red-600">{{ $stats['wrong'] }}</p>
        </div>
    </div>

    <div class="space-y-4">
        @foreach($questions as $index => $q)
        <div class="card overflow-hidden {{ $q['is_correct'] ? 'border-emerald-200' : 'border-red-200' }}">
            <div class="px-6 py-4 {{ $q['is_correct'] ? 'bg-emerald-50' : 'bg-red-50' }} flex items-center justify-between">
                <div class="flex items-center gap-3">
                    @if($q['is_correct'])
                    <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    @else
                    <div class="w-8 h-8 rounded-full bg-red-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    @endif
                    <span class="font-heading font-bold {{ $q['is_correct'] ? 'text-emerald-800' : 'text-red-800' }}">
                        Soal {{ $index + 1 }} — {{ $q['is_correct'] ? 'Benar' : 'Salah' }}
                    </span>
                </div>
                <span class="text-xs font-medium {{ $q['is_correct'] ? 'text-emerald-600' : 'text-red-600' }}">
                    +{{ $q['earned_score'] }}/{{ $q['score'] }} poin
                </span>
            </div>

            <div class="p-6">
                <p class="text-slate-800 font-medium mb-4">{{ $q['question'] }}</p>

                @if($q['type'] === 'multiple_choice' && $q['options'])
                <div class="space-y-2">
                    @foreach($q['options'] as $option)
                    @php
                        $isUserAnswer = strtolower(trim($option)) === strtolower(trim($q['user_answer']));
                        $isCorrectOption = strtolower(trim($option)) === strtolower(trim($q['correct_answer']));
                    @endphp
                    <div class="flex items-center p-3 rounded-xl border transition
                        {{ $isCorrectOption ? 'border-emerald-300 bg-emerald-50' : ($isUserAnswer && !$isCorrectOption ? 'border-red-300 bg-red-50' : 'border-slate-100 bg-slate-50') }}">
                        <div class="w-6 h-6 rounded-full border-2 flex-shrink-0 flex items-center justify-center mr-3
                            {{ $isCorrectOption ? 'border-emerald-500 bg-emerald-500' : ($isUserAnswer ? 'border-red-500 bg-red-500' : 'border-slate-300') }}">
                            @if($isCorrectOption)
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            @elseif($isUserAnswer)
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                            @endif
                        </div>
                        <span class="text-sm {{ $isCorrectOption ? 'text-emerald-800 font-semibold' : ($isUserAnswer ? 'text-red-800 font-medium' : 'text-slate-500') }}">
                            {{ $option }}
                        </span>
                        @if($isCorrectOption)
                            <span class="ml-auto text-xs font-semibold text-emerald-600 bg-emerald-100 px-2 py-0.5 rounded-full">Jawaban Benar</span>
                        @elseif($isUserAnswer)
                            <span class="ml-auto text-xs font-semibold text-red-600 bg-red-100 px-2 py-0.5 rounded-full">Jawaban Anda</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <div class="space-y-3">
                    <div class="p-3 rounded-xl border {{ $q['is_correct'] ? 'border-emerald-200 bg-emerald-50' : 'border-red-200 bg-red-50' }}">
                        <p class="text-xs font-medium {{ $q['is_correct'] ? 'text-emerald-600' : 'text-red-600' }} mb-1">Jawaban Anda:</p>
                        <p class="text-sm {{ $q['is_correct'] ? 'text-emerald-800' : 'text-red-800' }}">{{ $q['user_answer'] ?: '(Kosong)' }}</p>
                    </div>
                    @if(!$q['is_correct'])
                    <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50">
                        <p class="text-xs font-medium text-emerald-600 mb-1">Jawaban Benar:</p>
                        <p class="text-sm text-emerald-800 font-semibold">{{ $q['correct_answer'] }}</p>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="flex justify-center mt-8">
        <a href="{{ route('my-quizzes') }}" wire:navigate class="btn-primary">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Kuis Saya
        </a>
    </div>
</div>
