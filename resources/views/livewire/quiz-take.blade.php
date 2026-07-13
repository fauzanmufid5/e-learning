<div>
    @if(session('message'))
    <div class="alert-success mb-4">{{ session('message') }}</div>
    @endif

    <div class="card p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-heading font-bold text-slate-800">{{ $quiz->title }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">Durasi: {{ $quiz->duration }} menit</p>
            </div>
            @if($attempt && !$attempt->submitted_at)
            @php
                $endTime = $attempt->started_at->addMinutes($quiz->duration);
                $secondsLeft = (int) max(0, now()->diffInSeconds($endTime, false));
            @endphp
            <div class="text-right" x-data="countdownTimer({{ $secondsLeft }})" x-init="start()">
                <p class="text-xs text-slate-500">Waktu tersisa</p>
                <p class="text-xl font-heading font-bold"
                   :class="seconds <= 60 ? 'text-red-600 animate-pulse' : 'text-primary-600'">
                    <span x-text="formatted"></span>
                </p>
            </div>
            @endif
        </div>
    </div>

    @if($attempt && $attempt->submitted_at)
    <div class="card p-10 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 mb-4">
            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-2xl font-heading font-bold text-emerald-600">Quiz Selesai</h3>
        <p class="text-lg mt-2 text-slate-600">Skor: <span class="font-bold text-slate-800">{{ $attempt->score }}</span> / {{ $quiz->max_score }}</p>
        <a href="{{ route('quizzes.index', $courseId) }}" wire:navigate class="inline-flex items-center gap-1.5 mt-6 text-sm font-medium text-primary-600 hover:text-primary-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>
    @else
    <form wire:submit="submitQuiz">
        @foreach($quiz->questions as $index => $question)
        <div class="card p-6 mb-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-800">Soal {{ $index + 1 }}</h3>
                <span class="badge-primary">{{ $question->score }} poin</span>
            </div>
            <p class="text-slate-700 mb-4">{{ $question->question }}</p>

            @if($question->type === 'multiple_choice' && $question->options)
            <div class="space-y-2">
                @foreach(json_decode($question->options) as $optIndex => $option)
                <label class="flex items-center p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-primary-300 hover:bg-primary-50/50 transition group">
                    <input type="radio" wire:model="answers.{{ $question->id }}" value="{{ $option }}" class="w-4 h-4 text-primary-600 border-slate-300 focus:ring-primary-500">
                    <span class="ml-3 text-sm text-slate-700 group-hover:text-slate-900">{{ $option }}</span>
                </label>
                @endforeach
            </div>
            @else
            <textarea wire:model="answers.{{ $question->id }}" rows="3" class="input-field" placeholder="Tulis jawaban..."></textarea>
            @endif
        </div>
        @endforeach

        <div class="flex justify-between mt-6">
            <a href="{{ route('quizzes.index', $courseId) }}" wire:navigate class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Kumpulkan Quiz</button>
        </div>
    </form>
    @endif
</div>
