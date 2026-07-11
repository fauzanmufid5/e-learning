<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function view(User $user, Submission $submission): bool
    {
        $course = $submission->assignment->course;
        if ($user->isAdmin()) return true;
        if ($user->isDosen() && $course->dosen_id === $user->id) return true;
        if ($user->isMahasiswa() && $submission->user_id === $user->id) return true;
        return false;
    }

    public function grade(User $user, Submission $submission): bool
    {
        $course = $submission->assignment->course;
        return $user->isAdmin() || ($user->isDosen() && $course->dosen_id === $user->id);
    }
}
