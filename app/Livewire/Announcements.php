<?php

namespace App\Livewire;

use App\Models\Announcement;
use Livewire\Component;

class Announcements extends Component
{
    public function render()
    {
        $user = auth()->user();
        $role = $user?->role;

        $announcements = Announcement::with('author', 'course')
            ->where('published_at', '<=', now())
            ->where(function ($query) use ($role) {
                $query->where('target_role', 'all')
                      ->orWhere('target_role', $role);
            })
            ->orderBy('is_pinned', 'desc')
            ->latest('published_at')
            ->get();

        return view('livewire.announcements', compact('announcements'));
    }
}
