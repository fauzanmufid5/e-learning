<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DosenAssignmentOverview extends Component
{
    public $courses = [];

    public function mount()
    {
        $user = Auth::user();
        $this->courses = Course::where('dosen_id', $user->id)
            ->with(['assignments' => function ($q) {
                $q->withCount('submissions')->withCount(['submissions as graded_count' => fn($q) => $q->whereNotNull('score')]);
            }])
            ->withCount('students')
            ->get()
            ->map(fn($course) => [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'assignments' => $course->assignments,
                'total_assignments' => $course->assignments_count,
                'total_students' => $course->students_count,
            ]);
    }

    public function render()
    {
        return view('livewire.dosen-assignment-overview');
    }
}
