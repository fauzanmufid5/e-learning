<?php

namespace App\Livewire;

use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AnnouncementsManage extends Component
{
    public $showForm = false;
    public $editingId = null;
    public $title = '';
    public $content = '';
    public $type = 'umum';
    public $target_role = 'all';
    public $course_id = null;
    public $is_pinned = false;
    public $published_at = '';

    public $courses = [];

    public function mount()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            $this->courses = Course::all();
        } else {
            $this->courses = Course::where('dosen_id', $user->id)->get();
        }
        $this->published_at = now()->format('Y-m-d\TH:i');
    }

    public function create()
    {
        $this->reset(['title', 'content', 'type', 'target_role', 'course_id', 'is_pinned', 'published_at', 'editingId']);
        $this->published_at = now()->format('Y-m-d\TH:i');
        $this->showForm = true;
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        $this->editingId = $announcement->id;
        $this->title = $announcement->title;
        $this->content = $announcement->content;
        $this->type = $announcement->type;
        $this->target_role = $announcement->target_role;
        $this->course_id = $announcement->course_id;
        $this->is_pinned = $announcement->is_pinned;
        $this->published_at = $announcement->published_at?->format('Y-m-d\TH:i') ?? '';
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:umum,akademik,darurat',
            'target_role' => 'required|in:all,dosen,mahasiswa',
            'course_id' => 'nullable|exists:courses,id',
            'is_pinned' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'type' => $this->type,
            'target_role' => $this->target_role,
            'course_id' => $this->course_id ?: null,
            'author_id' => Auth::id(),
            'is_pinned' => $this->is_pinned,
            'published_at' => $this->published_at ?: now(),
        ];

        if ($this->editingId) {
            Announcement::findOrFail($this->editingId)->update($data);
            session()->flash('message', 'Pengumuman berhasil diperbarui.');
        } else {
            Announcement::create($data);
            session()->flash('message', 'Pengumuman berhasil dibuat.');
        }

        $this->resetForm();
    }

    public function togglePin($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->update(['is_pinned' => !$announcement->is_pinned]);
    }

    public function delete($id)
    {
        Announcement::findOrFail($id)->delete();
        session()->flash('message', 'Pengumuman berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['title', 'content', 'type', 'target_role', 'course_id', 'is_pinned', 'published_at', 'editingId', 'showForm']);
    }

    public function render()
    {
        $user = Auth::user();
        $query = Announcement::with('author', 'course');
        if (!$user->isAdmin()) {
            $query->where('author_id', $user->id);
        }
        $announcements = $query->latest()->get();

        return view('livewire.announcements-manage', compact('announcements'));
    }
}
