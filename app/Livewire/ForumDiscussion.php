<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\ForumThread as ForumThreadModel;
use App\Models\ForumReply;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ForumDiscussion extends Component
{
    public $courseId;
    public $threadId;
    public $replyContent;

    public function mount($courseId, $threadId)
    {
        $this->courseId = $courseId;
        $this->threadId = $threadId;
    }

    public function addReply()
    {
        $this->validate([
            'replyContent' => 'required|string',
        ]);

        ForumReply::create([
            'thread_id' => $this->threadId,
            'user_id' => Auth::id(),
            'content' => $this->replyContent,
        ]);

        $this->replyContent = '';
        session()->flash('message', 'Balasan berhasil ditambahkan.');
    }

    public function render()
    {
        $thread = ForumThreadModel::with(['user', 'replies.user'])->findOrFail($this->threadId);
        $course = Course::findOrFail($this->courseId);

        return view('livewire.forum-discussion', compact('thread', 'course'));
    }
}
