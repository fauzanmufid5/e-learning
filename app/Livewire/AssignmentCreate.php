<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AssignmentCreate extends Component
{
    use WithFileUploads;

    public $courseId;
    public $course;
    public $title = '';
    public $description = '';
    public $deadline = '';
    public $max_score = 100;
    public $file;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
        $this->course = Course::findOrFail($courseId);

        abort_unless(
            auth()->user()->role === 'admin' || $this->course->dosen_id === auth()->id(),
            403
        );

        $this->deadline = Carbon::now()->addWeek()->format('Y-m-d\TH:i');
    }

    public function save()
    {
        $this->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'deadline'    => 'required|date|after:now',
            'max_score'   => 'required|integer|min:1|max:1000',
            'file'        => 'nullable|file|max:20480',
        ]);

        $data = [
            'course_id'   => $this->courseId,
            'title'       => $this->title,
            'description' => $this->description,
            'deadline'    => $this->deadline,
            'max_score'   => $this->max_score,
        ];

        if ($this->file) {
            $data['file_path'] = $this->file->store('assignments', 'public');
        }

        Assignment::create($data);

        session()->flash('success', 'Tugas berhasil dibuat.');
        return redirect()->route('assignments.index', $this->courseId);
    }

    public function render()
    {
        return view('livewire.assignment-create')->layout('layouts.app');
    }
}
