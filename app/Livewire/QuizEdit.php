<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class QuizEdit extends Component
{
    public $courseId;
    public $quizId;
    public $title;
    public $description;
    public $duration = 30;
    public $start_time;
    public $end_time;
    public $max_score = 100;
    public $is_active = true;

    public $questions = [];
    public $deletedQuestionIds = [];

    public function mount($courseId, $quizId)
    {
        if (Auth::user()->role === 'mahasiswa') {
            abort(403);
        }

        $this->courseId = $courseId;
        $this->quizId = $quizId;

        $quiz = Quiz::with('questions')->findOrFail($quizId);

        $this->title = $quiz->title;
        $this->description = $quiz->description;
        $this->duration = $quiz->duration;
        $this->start_time = $quiz->start_time->format('Y-m-d\TH:i');
        $this->end_time = $quiz->end_time->format('Y-m-d\TH:i');
        $this->max_score = $quiz->max_score;
        $this->is_active = $quiz->is_active;

        foreach ($quiz->questions as $question) {
            $this->questions[] = [
                'id' => $question->id,
                'type' => $question->type,
                'question' => $question->question,
                'options' => is_array($question->options) ? $question->options : json_decode($question->options, true),
                'answer' => $question->answer,
                'score' => $question->score,
            ];
        }
    }

    public function addQuestion()
    {
        $this->questions[] = [
            'type' => 'multiple_choice',
            'question' => '',
            'options' => ['', '', '', ''],
            'answer' => '',
            'score' => 1,
        ];
    }

    public function removeQuestion($index)
    {
        if (isset($this->questions[$index]['id'])) {
            $this->deletedQuestionIds[] = $this->questions[$index]['id'];
        }
        unset($this->questions[$index]);
        $this->questions = array_values($this->questions);
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $quiz = Quiz::findOrFail($this->quizId);
        $quiz->update([
            'title' => $this->title,
            'description' => $this->description,
            'duration' => $this->duration,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'max_score' => $this->max_score,
            'is_active' => $this->is_active,
        ]);

        if (!empty($this->deletedQuestionIds)) {
            Question::whereIn('id', $this->deletedQuestionIds)->delete();
        }

        foreach ($this->questions as $index => $q) {
            if (!empty($q['id'])) {
                Question::findOrFail($q['id'])->update([
                    'type' => $q['type'],
                    'question' => $q['question'],
                    'options' => json_encode($q['options']),
                    'answer' => $q['answer'],
                    'score' => $q['score'],
                    'order' => $index + 1,
                ]);
            } else {
                Question::create([
                    'quiz_id' => $this->quizId,
                    'type' => $q['type'],
                    'question' => $q['question'],
                    'options' => json_encode($q['options']),
                    'answer' => $q['answer'],
                    'score' => $q['score'],
                    'order' => $index + 1,
                ]);
            }
        }

        session()->flash('message', 'Quiz berhasil diperbarui.');
        $this->redirect(route('quizzes.detail', [$this->courseId, $this->quizId]), navigate: true);
    }

    public function render()
    {
        $course = Course::findOrFail($this->courseId);
        return view('livewire.quiz-edit', ['course' => $course]);
    }
}
