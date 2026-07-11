<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DosenQuizOverview extends Component
{
    public $courses = [];

    public function mount()
    {
        $user = Auth::user();
        $this->courses = Course::where('dosen_id', $user->id)
            ->with(['quizzes' => function ($q) {
                $q->withCount('attempts')->withCount(['attempts as completed_count' => fn($q) => $q->whereNotNull('score')]);
            }])
            ->withCount('students')
            ->get()
            ->map(fn($course) => [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'quizzes' => $course->quizzes,
                'total_quizzes' => $course->quizzes_count,
                'total_students' => $course->students_count,
            ]);
    }

    public function render()
    {
        return view('livewire.dosen-quiz-overview');
    }
}
