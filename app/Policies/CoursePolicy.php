<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Course $course): bool
    {
        if ($user->isAdmin()) return true;
        if ($user->isDosen() && $course->dosen_id === $user->id) return true;
        if ($user->isMahasiswa() && $course->students()->where('user_id', $user->id)->exists()) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isDosen();
    }

    public function update(User $user, Course $course): bool
    {
        return $user->isAdmin() || ($user->isDosen() && $course->dosen_id === $user->id);
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->isAdmin() || ($user->isDosen() && $course->dosen_id === $user->id);
    }
}
