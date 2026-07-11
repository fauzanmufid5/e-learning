<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\ForumThread as ForumThreadModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ForumThread extends Component
{
    public $courseId;
    public $title;
    public $content;
    public $showForm = false;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
    }

    public function create()
    {
        $this->reset(['title', 'content']);
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        ForumThreadModel::create([
            'course_id' => $this->courseId,
            'user_id' => Auth::id(),
            'title' => $this->title,
            'content' => $this->content,
        ]);

        session()->flash('message', 'Thread berhasil dibuat.');
        $this->reset(['title', 'content', 'showForm']);
    }

    public function render()
    {
        $course = Course::findOrFail($this->courseId);
        $threads = ForumThreadModel::where('course_id', $this->courseId)
            ->with('user', 'replies')
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.forum-thread', compact('course', 'threads'));
    }
}
