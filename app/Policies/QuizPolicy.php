<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function view(User $user, Quiz $quiz): bool
    {
        $course = $quiz->course;
        if ($user->isAdmin()) return true;
        if ($user->isDosen() && $course->dosen_id === $user->id) return true;
        if ($user->isMahasiswa() && $course->students()->where('user_id', $user->id)->exists()) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isDosen();
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin() || ($user->isDosen() && $quiz->course->dosen_id === $user->id);
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin() || ($user->isDosen() && $quiz->course->dosen_id === $user->id);
    }

    public function take(User $user, Quiz $quiz): bool
    {
        if (! $user->isMahasiswa()) return false;
        if (! $quiz->is_active) return false;
        if ($quiz->start_time && now()->lt($quiz->start_time)) return false;
        if ($quiz->end_time && now()->gt($quiz->end_time)) return false;
        return $quiz->course->students()->where('user_id', $user->id)->exists();
    }
}
