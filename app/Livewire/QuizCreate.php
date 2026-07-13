<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class QuizCreate extends Component
{
    public $courseId;
    public $title;
    public $description;
    public $duration = 30;
    public $start_time;
    public $end_time;
    public $max_score = 100;
    public $is_active = true;

    public $questions = [];

    public function mount($courseId)
    {
        if (Auth::user()->role === 'mahasiswa') {
            abort(403);
        }
        $this->courseId = $courseId;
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

        $quiz = Quiz::create([
            'course_id' => $this->courseId,
            'title' => $this->title,
            'description' => $this->description,
            'duration' => $this->duration,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'max_score' => $this->max_score,
            'is_active' => $this->is_active,
        ]);

        foreach ($this->questions as $index => $q) {
            Question::create([
                'quiz_id' => $quiz->id,
                'type' => $q['type'],
                'question' => $q['question'],
                'options' => json_encode($q['options']),
                'answer' => $q['answer'],
                'score' => $q['score'],
                'order' => $index + 1,
            ]);
        }

        session()->flash('message', 'Quiz berhasil dibuat.');
        $this->redirect(route('quizzes.index', $this->courseId), navigate: true);
    }

    public function render()
    {
        $course = Course::findOrFail($this->courseId);
        return view('livewire.quiz-create', ['course' => $course]);
    }
}
