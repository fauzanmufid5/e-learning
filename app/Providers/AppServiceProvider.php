<?php

namespace App\Providers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\Submission;
use App\Models\User;
use App\Policies\AssignmentPolicy;
use App\Policies\CoursePolicy;
use App\Policies\QuizPolicy;
use App\Policies\SubmissionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Assignment::class, AssignmentPolicy::class);
        Gate::policy(Quiz::class, QuizPolicy::class);
        Gate::policy(Submission::class, SubmissionPolicy::class);

        Gate::define('manage-users', fn(User $user) => $user->isAdmin());
        Gate::define('manage-course', fn(User $user, Course $course) => $user->isAdmin() || $course->dosen_id === $user->id);
    }
}
