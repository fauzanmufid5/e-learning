<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Material;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseProgress extends Component
{
    public $courseId;
    public $students = [];
    public $isDosen = false;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
    }

    public function render()
    {
        $course = Course::with(['modules.materials', 'assignments', 'students'])->findOrFail($this->courseId);
        $user = Auth::user();
        $this->isDosen = $user->isDosen();

        $totalMaterials = 0;
        foreach ($course->modules as $module) {
            $totalMaterials += $module->materials->count();
        }
        $totalAssignments = $course->assignments->count();

        if ($this->isDosen) {
            foreach ($course->students as $student) {
                $submissions = Submission::where('user_id', $student->id)
                    ->whereIn('assignment_id', $course->assignments->pluck('id'))
                    ->get();

                $submittedCount = $submissions->count();
                $avgScore = $submissions->whereNotNull('score')->avg('score');
                $progress = $totalAssignments > 0 ? round(($submittedCount / $totalAssignments) * 100) : 0;

                $this->students[] = [
                    'id' => $student->id,
                    'name' => $student->name,
                    'nim' => $student->nim ?? '-',
                    'submitted' => $submittedCount,
                    'total' => $totalAssignments,
                    'progress' => $progress,
                    'avg_score' => $avgScore ? round($avgScore) : null,
                ];
            }

            $materialProgress = $totalMaterials > 0 ? 100 : 0;

            return view('livewire.course-progress', compact(
                'course', 'totalMaterials', 'totalAssignments',
                'materialProgress'
            ));
        }

        $submissions = Submission::where('user_id', $user->id)
            ->whereIn('assignment_id', $course->assignments->pluck('id'))
            ->get();

        $submittedAssignments = $submissions->count();
        $averageScore = $submissions->whereNotNull('score')->avg('score');
        $materialProgress = $totalMaterials > 0 ? 100 : 0;
        $assignmentProgress = $totalAssignments > 0 ? round(($submittedAssignments / $totalAssignments) * 100) : 0;

        return view('livewire.course-progress', compact(
            'course', 'totalMaterials', 'totalAssignments',
            'submittedAssignments', 'averageScore',
            'materialProgress', 'assignmentProgress'
        ));
    }
}
