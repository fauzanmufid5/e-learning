<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AssignmentList extends Component
{
    public $courseId;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
    }

    public function render()
    {
        $course = Course::findOrFail($this->courseId);
        $assignments = Assignment::where('course_id', $this->courseId)
            ->with(['submissions' => function ($q) {
                if (Auth::user()->role === 'mahasiswa') {
                    $q->where('user_id', Auth::id());
                }
            }])
            ->orderBy('deadline', 'desc')
            ->get();

        return view('livewire.assignment-list', [
            'course' => $course,
            'assignments' => $assignments,
        ]);
    }
}
