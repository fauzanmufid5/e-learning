<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    public function viewAny(User $user, Assignment $assignment): bool
    {
        return $this->view($user, $assignment);
    }

    public function view(User $user, Assignment $assignment): bool
    {
        $course = $assignment->course;
        if ($user->isAdmin()) return true;
        if ($user->isDosen() && $course->dosen_id === $user->id) return true;
        if ($user->isMahasiswa() && $course->students()->where('user_id', $user->id)->exists()) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isDosen();
    }

    public function update(User $user, Assignment $assignment): bool
    {
        return $user->isAdmin() || ($user->isDosen() && $assignment->course->dosen_id === $user->id);
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        return $user->isAdmin() || ($user->isDosen() && $assignment->course->dosen_id === $user->id);
    }

    public function submit(User $user, Assignment $assignment): bool
    {
        if (! $user->isMahasiswa()) return false;
        return $assignment->course->students()->where('user_id', $user->id)->exists();
    }

    public function grade(User $user, Assignment $assignment): bool
    {
        return $user->isAdmin() || ($user->isDosen() && $assignment->course->dosen_id === $user->id);
    }
}
