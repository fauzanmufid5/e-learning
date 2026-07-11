<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DosenStudentGrades extends Component
{
    public $courseGrades = [];
    public $overallAverage = null;

    public function mount()
    {
        $user = Auth::user();
        $courses = Course::where('dosen_id', $user->id)->with(['assignments', 'students'])->get();

        foreach ($courses as $course) {
            $courseData = [
                'course' => $course,
                'students' => [],
            ];

            foreach ($course->students as $student) {
                $submissions = Submission::where('user_id', $student->id)
                    ->whereIn('assignment_id', $course->assignments->pluck('id'))
                    ->get();

                $totalAssignments = $course->assignments->count();
                $submitted = $submissions->count();
                $avgScore = $submissions->whereNotNull('score')->avg('score');

                $courseData['students'][] = [
                    'name' => $student->name,
                    'nim' => $student->nim ?? '-',
                    'total_assignments' => $totalAssignments,
                    'submitted' => $submitted,
                    'avg_score' => $avgScore ? round($avgScore) : null,
                ];
            }

            usort($courseData['students'], fn($a, $b) => ($b['avg_score'] ?? 0) <=> ($a['avg_score'] ?? 0));
            $this->courseGrades[] = $courseData;
        }

        $allScores = collect();
        foreach ($this->courseGrades as $cg) {
            foreach ($cg['students'] as $s) {
                if ($s['avg_score'] !== null) {
                    $allScores->push($s['avg_score']);
                }
            }
        }
        if ($allScores->count() > 0) {
            $this->overallAverage = round($allScores->avg());
        }
    }

    public function render()
    {
        return view('livewire.dosen-student-grades');
    }
}
