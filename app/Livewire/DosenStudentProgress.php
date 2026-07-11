<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DosenStudentProgress extends Component
{
    public $courseProgress = [];

    public function mount()
    {
        $user = Auth::user();
        $courses = Course::where('dosen_id', $user->id)->with(['assignments', 'modules.materials', 'students'])->get();

        foreach ($courses as $course) {
            $totalMaterials = 0;
            foreach ($course->modules as $module) {
                $totalMaterials += $module->materials->count();
            }
            $totalAssignments = $course->assignments->count();

            $studentData = [];
            foreach ($course->students as $student) {
                $submittedAssignments = Submission::where('user_id', $student->id)
                    ->whereIn('assignment_id', $course->assignments->pluck('id'))
                    ->count();
                $avgScore = Submission::where('user_id', $student->id)
                    ->whereIn('assignment_id', $course->assignments->pluck('id'))
                    ->whereNotNull('score')->avg('score');
                $assignmentProgress = $totalAssignments > 0 ? round(($submittedAssignments / $totalAssignments) * 100) : 0;

                $studentData[] = [
                    'name' => $student->name,
                    'nim' => $student->nim ?? '-',
                    'submitted' => $submittedAssignments,
                    'total' => $totalAssignments,
                    'progress' => $assignmentProgress,
                    'avg_score' => $avgScore ? round($avgScore) : null,
                ];
            }

            usort($studentData, fn($a, $b) => $b['progress'] <=> $a['progress']);
            $this->courseProgress[] = [
                'course' => $course,
                'total_materials' => $totalMaterials,
                'total_assignments' => $totalAssignments,
                'students' => $studentData,
            ];
        }
    }

    public function render()
    {
        return view('livewire.dosen-student-progress');
    }
}
