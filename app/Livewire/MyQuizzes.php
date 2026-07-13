<?php

namespace App\Livewire;

use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MyQuizzes extends Component
{
    public $quizzes = [];

    public function mount()
    {
        $user = Auth::user();
        $courses = $user->enrolledCourses()->with(['quizzes', 'dosen'])->get();
        $now = now();

        foreach ($courses as $course) {
            foreach ($course->quizzes as $quiz) {
                $attempt = QuizAttempt::where('user_id', $user->id)
                    ->where('quiz_id', $quiz->id)->first();

                $this->quizzes[] = [
                    'id' => $quiz->id,
                    'title' => $quiz->title,
                    'course' => $course->name,
                    'course_id' => $course->id,
                    'dosen' => $course->dosen->name ?? '-',
                    'is_active' => $quiz->is_active,
                    'start_time' => $quiz->start_time,
                    'end_time' => $quiz->end_time,
                    'duration' => $quiz->duration,
                    'attempted' => $attempt ? true : false,
                    'submitted' => $attempt && $attempt->submitted_at ? true : false,
                    'score' => $attempt?->score,
                    'max_score' => $quiz->max_score,
                    'is_available' => $quiz->is_active && $quiz->start_time && $quiz->end_time && $quiz->start_time <= $now && $quiz->end_time >= $now,
                    'unavailable_reason' => !$quiz->is_active ? 'Non-aktif oleh dosen'
                        : ($now->lt($quiz->start_time) ? 'Mulai ' . $quiz->start_time->format('d M H:i')
                        : ($now->gt($quiz->end_time) ? 'Sudah ditutup' : '')),
                ];
            }
        }

        usort($this->quizzes, fn($a, $b) => ($a['start_time'] ?? now()) <=> ($b['start_time'] ?? now()));
    }

    public function render()
    {
        return view('livewire.my-quizzes');
    }
}
