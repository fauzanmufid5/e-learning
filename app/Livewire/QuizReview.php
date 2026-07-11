<?php

namespace App\Livewire;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class QuizReview extends Component
{
    public $courseId;
    public $quizId;
    public $quiz;
    public $attempt;
    public $questions = [];
    public $stats = [
        'total' => 0,
        'correct' => 0,
        'wrong' => 0,
        'score' => 0,
        'max_score' => 0,
    ];

    public function mount($courseId, $quizId)
    {
        $this->courseId = $courseId;
        $this->quizId = $quizId;

        $this->quiz = Quiz::with('questions')->findOrFail($quizId);
        $this->attempt = QuizAttempt::where('quiz_id', $quizId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$this->attempt || !$this->attempt->submitted_at) {
            abort(404);
        }

        $this->stats['max_score'] = $this->quiz->max_score;
        $this->stats['score'] = $this->attempt->score ?? 0;

        foreach ($this->quiz->questions as $question) {
            $userAnswer = $this->attempt->answers[$question->id] ?? '';
            $correctAnswer = $question->answer;
            $isCorrect = strtolower(trim($userAnswer)) === strtolower(trim($correctAnswer));

            $this->questions[] = [
                'id' => $question->id,
                'order' => $question->order,
                'type' => $question->type,
                'question' => $question->question,
                'options' => is_array($question->options) ? $question->options : json_decode($question->options, true),
                'correct_answer' => $correctAnswer,
                'user_answer' => $userAnswer,
                'is_correct' => $isCorrect,
                'score' => $question->score,
                'earned_score' => $isCorrect ? $question->score : 0,
            ];

            $this->stats['total']++;
            if ($isCorrect) {
                $this->stats['correct']++;
            } else {
                $this->stats['wrong']++;
            }
        }
    }

    public function render()
    {
        return view('livewire.quiz-review');
    }
}
