<?php

namespace App\Livewire;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class QuizTake extends Component
{
    public $courseId;
    public $quizId;
    public $answers = [];
    public $attempt;
    public $timeRemaining;

    public function mount($courseId, $quizId)
    {
        $this->courseId = $courseId;
        $this->quizId = $quizId;

        $quiz = Quiz::findOrFail($this->quizId);

        if (Auth::user()->role === 'mahasiswa') {
            $this->attempt = QuizAttempt::firstOrCreate(
                ['quiz_id' => $this->quizId, 'user_id' => Auth::id()],
                ['started_at' => now()]
            );

            foreach ($quiz->questions as $question) {
                $this->answers[$question->id] = $this->attempt->answers[$question->id] ?? '';
            }
        }
    }

    public function submitQuiz()
    {
        $quiz = Quiz::with('questions')->findOrFail($this->quizId);
        $totalScore = 0;

        foreach ($quiz->questions as $question) {
            $userAnswer = $this->answers[$question->id] ?? '';
            if (strtolower(trim($userAnswer)) === strtolower(trim($question->answer))) {
                $totalScore += $question->score;
            }
        }

        $this->attempt->update([
            'answers' => $this->answers,
            'score' => $totalScore,
            'submitted_at' => now(),
        ]);

        session()->flash('message', "Quiz selesai! Skor Anda: $totalScore / {$quiz->max_score}");
        $this->redirect(route('quizzes.index', $this->courseId), navigate: true);
    }

    public function render()
    {
        $quiz = Quiz::with('questions')->findOrFail($this->quizId);
        return view('livewire.quiz-take', ['quiz' => $quiz]);
    }
}
