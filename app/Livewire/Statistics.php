<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\User;
use App\Models\Submission;
use App\Models\QuizAttempt;
use App\Models\ForumThread;
use App\Models\ForumReply;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Statistics extends Component
{
    public $totalCourses;
    public $totalStudents;
    public $totalDosen;
    public $totalSubmissions;
    public $totalQuizAttempts;
    public $totalForumThreads;
    public $totalForumReplies;
    public $averageScore;
    public $courseStats = [];

    public function mount()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $this->totalCourses = Course::count();
        $this->totalStudents = User::where('role', 'mahasiswa')->count();
        $this->totalDosen = User::where('role', 'dosen')->count();
        $this->totalSubmissions = Submission::count();
        $this->totalQuizAttempts = QuizAttempt::count();
        $this->totalForumThreads = ForumThread::count();
        $this->totalForumReplies = ForumReply::count();
        $this->averageScore = round(Submission::whereNotNull('score')->avg('score') ?? 0);

        $courses = Course::withCount(['enrollments', 'assignments', 'quizzes', 'forumThreads'])->get();
        foreach ($courses as $course) {
            $this->courseStats[] = [
                'name' => $course->name,
                'students' => $course->enrollments_count,
                'assignments' => $course->assignments_count,
                'quizzes' => $course->quizzes_count,
                'threads' => $course->forum_threads_count,
            ];
        }
    }

    public function render()
    {
        return view('livewire.statistics');
    }
}
