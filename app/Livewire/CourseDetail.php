<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\Material;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseDetail extends Component
{
    public $courseId;
    public $selectedUserId;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
    }

    public function enrollStudent()
    {
        if (Auth::user()->role === 'mahasiswa') {
            $this->selectedUserId = Auth::id();
        }

        $this->validate(['selectedUserId' => 'required|exists:users,id']);

        $exists = Enrollment::where('user_id', $this->selectedUserId)
            ->where('course_id', $this->courseId)->exists();

        if ($exists) {
            session()->flash('error', 'Mahasiswa sudah terdaftar.');
            return;
        }

        Enrollment::create([
            'user_id' => $this->selectedUserId,
            'course_id' => $this->courseId,
        ]);

        session()->flash('message', 'Mahasiswa berhasil ditambahkan.');
    }

    public function removeStudent($enrollmentId)
    {
        $enrollment = Enrollment::findOrFail($enrollmentId);
        if ($enrollment->user_id === Auth::id() || Auth::user()->role !== 'mahasiswa') {
            $enrollment->delete();
            session()->flash('message', 'Mahasiswa berhasil dikeluarkan.');
        }
    }

    public function render()
    {
        $course = Course::with(['dosen', 'modules.materials', 'assignments', 'quizzes', 'enrollments.user', 'forumThreads'])
            ->findOrFail($this->courseId);

        $students = User::where('role', 'mahasiswa')
            ->whereNotIn('id', $course->enrollments->pluck('user_id'))
            ->get();

        $user = Auth::user();
        $progress = null;

        if ($user->isMahasiswa() && $course->students()->where('user_id', $user->id)->exists()) {
            $totalMaterials = Material::whereIn('module_id', $course->modules->pluck('id'))->count();
            $totalAssignments = $course->assignments->count();
            $submittedAssignments = Submission::where('user_id', $user->id)
                ->whereIn('assignment_id', $course->assignments->pluck('id'))->count();
            $avgScore = Submission::where('user_id', $user->id)
                ->whereIn('assignment_id', $course->assignments->pluck('id'))
                ->whereNotNull('score')->avg('score');

            $progress = [
                'totalMaterials' => $totalMaterials,
                'totalAssignments' => $totalAssignments,
                'submittedAssignments' => $submittedAssignments,
                'assignmentPercentage' => $totalAssignments > 0 ? round(($submittedAssignments / $totalAssignments) * 100) : 0,
                'avgScore' => $avgScore ? round($avgScore) : null,
            ];
        }

        return view('livewire.course-detail', [
            'course' => $course,
            'students' => $students,
            'progress' => $progress,
        ]);
    }
}
