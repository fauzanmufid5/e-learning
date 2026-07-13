<?php

namespace App\Livewire;

use App\Models\Quiz;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class QuizDetail extends Component
{
    public $courseId;
    public $quizId;
    public $quiz;
    public $questions = [];
    public $stats = [
        'total' => 0,
        'totalScore' => 0,
        'totalAttempts' => 0,
        'averageScore' => 0,
    ];

    public function mount($courseId, $quizId)
    {
        $this->courseId = $courseId;
        $this->quizId = $quizId;

        $this->quiz = Quiz::with('questions')->withCount('attempts')->findOrFail($quizId);

        foreach ($this->quiz->questions as $question) {
            $options = is_array($question->options) ? $question->options : json_decode($question->options, true);

            $this->questions[] = [
                'id' => $question->id,
                'order' => $question->order,
                'type' => $question->type,
                'question' => $question->question,
                'options' => $options,
                'answer' => $question->answer,
                'score' => $question->score,
            ];

            $this->stats['total']++;
            $this->stats['totalScore'] += $question->score;
        }

        $this->stats['totalAttempts'] = $this->quiz->attempts_count;

        $avg = $this->quiz->attempts()->whereNotNull('score')->avg('score');
        $this->stats['averageScore'] = $avg ? round($avg, 1) : 0;
    }

    public function deleteQuiz()
    {
        $this->quiz->questions()->delete();
        $this->quiz->attempts()->delete();
        $this->quiz->delete();

        session()->flash('message', 'Quiz berhasil dihapus.');
        $this->redirect(route('quizzes.index', $this->courseId), navigate: true);
    }

    public function render()
    {
        return view('livewire.quiz-detail');
    }
}
