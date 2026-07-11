<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class AssignmentDetail extends Component
{
    use WithFileUploads;

    public $courseId;
    public $assignmentId;
    public $file;
    public $notes;
    public $submission;

    public function mount($courseId, $assignmentId)
    {
        $this->courseId = $courseId;
        $this->assignmentId = $assignmentId;

        if (Auth::user()->role === 'mahasiswa') {
            $this->submission = Submission::where('assignment_id', $this->assignmentId)
                ->where('user_id', Auth::id())->first();
        }
    }

    public function submitAssignment()
    {
        $this->validate([
            'file' => 'nullable|file|max:10240',
            'notes' => 'nullable|string',
        ]);

        $data = [
            'assignment_id' => $this->assignmentId,
            'user_id' => Auth::id(),
            'notes' => $this->notes,
            'submitted_at' => now(),
        ];

        if ($this->file) {
            $data['file_path'] = $this->file->store('submissions', 'public');
        }

        Submission::updateOrCreate(
            ['assignment_id' => $this->assignmentId, 'user_id' => Auth::id()],
            $data
        );

        session()->flash('message', 'Tugas berhasil dikumpulkan.');
        $this->submission = Submission::where('assignment_id', $this->assignmentId)
            ->where('user_id', Auth::id())->first();
    }

    public function render()
    {
        $assignment = Assignment::with(['course', 'submissions.user'])->findOrFail($this->assignmentId);
        return view('livewire.assignment-detail', ['assignment' => $assignment]);
    }
}
