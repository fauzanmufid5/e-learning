<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class StudentGrades extends Component
{
    public $grades = [];
    public $overallAverage = null;

    public function mount()
    {
        $user = Auth::user();
        $courses = $user->enrolledCourses()->with(['assignments', 'dosen'])->get();

        foreach ($courses as $course) {
            $submissions = Submission::where('user_id', $user->id)
                ->whereIn('assignment_id', $course->assignments->pluck('id'))
                ->get();

            $totalAsgn = $course->assignments->count();
            $submitted = $submissions->count();
            $avgScore = $submissions->whereNotNull('score')->avg('score');

            $this->grades[] = [
                'course' => $course,
                'totalAssignments' => $totalAsgn,
                'submitted' => $submitted,
                'percentage' => $totalAsgn > 0 ? round(($submitted / $totalAsgn) * 100) : 0,
                'avgScore' => $avgScore ? round($avgScore) : null,
            ];
        }

        $allScores = collect($this->grades)->pluck('avgScore')->filter();
        if ($allScores->count() > 0) {
            $this->overallAverage = round($allScores->avg());
        }
    }

    public function render()
    {
        return view('livewire.student-grades');
    }
}
