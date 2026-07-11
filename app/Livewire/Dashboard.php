<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalCourses = 0;
    public $totalStudents = 0;
    public $totalDosen = 0;
    public $myCourses = [];
    public $recentSubmissions = [];
    public $upcomingAssignments = [];
    public $upcomingQuizzes = [];
    public $courseProgress = [];

    public function mount()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $this->totalCourses = Course::count();
            $this->totalStudents = User::where('role', 'mahasiswa')->count();
            $this->totalDosen = User::where('role', 'dosen')->count();
            $this->recentSubmissions = Submission::with(['assignment.course', 'user'])
                ->latest()->take(5)->get();
        } elseif ($user->role === 'dosen') {
            $this->myCourses = Course::where('dosen_id', $user->id)->get();
            $this->totalStudents = 0;
            foreach ($this->myCourses as $course) {
                $this->totalStudents += $course->students()->count();
            }
            $this->recentSubmissions = Submission::whereHas('assignment.course', function ($q) use ($user) {
                $q->where('dosen_id', $user->id);
            })->whereNull('score')->with(['assignment', 'user'])->latest()->take(5)->get();
        } else {
            $courses = $user->enrolledCourses()->with('dosen')->get();
            $this->myCourses = $courses;
            $courseIds = $courses->pluck('id');

            $this->upcomingAssignments = Assignment::whereIn('course_id', $courseIds)
                ->where('deadline', '>', now())->with('course')
                ->orderBy('deadline')->take(5)->get();

            $this->upcomingQuizzes = Quiz::whereIn('course_id', $courseIds)
                ->where('is_active', true)
                ->where('start_time', '>', now())->with('course')
                ->orderBy('start_time')->take(5)->get();

            foreach ($courses as $course) {
                $totalAsgn = $course->assignments->count();
                $submitted = Submission::where('user_id', $user->id)
                    ->whereIn('assignment_id', $course->assignments->pluck('id'))->count();
                $avgScore = Submission::where('user_id', $user->id)
                    ->whereIn('assignment_id', $course->assignments->pluck('id'))
                    ->whereNotNull('score')->avg('score');

                $this->courseProgress[] = [
                    'course' => $course,
                    'total' => $totalAsgn,
                    'submitted' => $submitted,
                    'percentage' => $totalAsgn > 0 ? round(($submitted / $totalAsgn) * 100) : 0,
                    'avgScore' => $avgScore ? round($avgScore) : null,
                ];
            }
        }
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
