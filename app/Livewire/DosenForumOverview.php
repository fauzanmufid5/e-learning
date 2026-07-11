<?php

namespace App\Livewire;

use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DosenForumOverview extends Component
{
    public $courses = [];

    public function mount()
    {
        $user = Auth::user();
        $this->courses = Course::where('dosen_id', $user->id)
            ->with(['forumThreads.user', 'forumThreads.replies'])
            ->get()
            ->map(fn($course) => [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'threads' => $course->forumThreads->sortByDesc('created_at')->take(5)->values(),
                'total_threads' => $course->forumThreads->count(),
                'total_replies' => $course->forumThreads->sum(fn($t) => $t->replies->count()),
            ]);
    }

    public function render()
    {
        return view('livewire.dosen-forum-overview');
    }
}
