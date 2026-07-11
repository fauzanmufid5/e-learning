<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class QuizList extends Component
{
    public $courseId;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
    }

    public function render()
    {
        $course = Course::findOrFail($this->courseId);
        $quizzes = Quiz::where('course_id', $this->courseId)
            ->with(['attempts' => function ($q) {
                if (Auth::user()->role === 'mahasiswa') {
                    $q->where('user_id', Auth::id());
                }
            }])
            ->orderBy('start_time', 'desc')
            ->get();

        return view('livewire.quiz-list', [
            'course' => $course,
            'quizzes' => $quizzes,
        ]);
    }
}
