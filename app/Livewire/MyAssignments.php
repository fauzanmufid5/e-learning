<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class MyAssignments extends Component
{
    use WithFileUploads;

    public $assignments = [];
    public $activeTab = 'open';
    public $summary = [
        'total' => 0,
        'open' => 0,
        'closed' => 0,
        'submitted' => 0,
        'graded' => 0,
    ];

    // Modal properties
    public $showModal = false;
    public $selectedAssignmentId = null;
    public $selectedAssignmentTitle = '';
    public $selectedCourseId = null;
    public $file;
    public $notes = '';
    public $isSubmitting = false;

    // Success properties
    public $showSuccess = false;
    public $successData = null;

    public function mount()
    {
        $this->loadAssignments();
    }

    public function loadAssignments()
    {
        $this->assignments = [];
        $this->summary = ['total' => 0, 'open' => 0, 'closed' => 0, 'submitted' => 0, 'graded' => 0];

        $user = Auth::user();
        $courses = $user->enrolledCourses()->with(['assignments', 'dosen'])->get();
        $now = now();

        foreach ($courses as $course) {
            foreach ($course->assignments as $asgn) {
                $submission = Submission::where('user_id', $user->id)
                    ->where('assignment_id', $asgn->id)->first();

                $isOpen = $asgn->deadline && $asgn->deadline > $now;
                $isSubmitted = $submission ? true : false;
                $isGraded = $submission && $submission->score !== null;

                $this->assignments[] = [
                    'id' => $asgn->id,
                    'title' => $asgn->title,
                    'description' => $asgn->description,
                    'deadline' => $asgn->deadline,
                    'course' => $course->name,
                    'course_id' => $course->id,
                    'dosen' => $course->dosen->name ?? '-',
                    'max_score' => $asgn->max_score,
                    'file_path' => $asgn->file_path,
                    'submitted' => $isSubmitted,
                    'score' => $submission?->score,
                    'feedback' => $submission?->feedback,
                    'submitted_at' => $submission?->submitted_at,
                    'submission_file' => $submission?->file_path,
                    'submission_notes' => $submission?->notes,
                    'is_open' => $isOpen,
                    'is_graded' => $isGraded,
                ];

                $this->summary['total']++;
                if ($isOpen && !$isSubmitted) {
                    $this->summary['open']++;
                } elseif (!$isOpen && !$isSubmitted) {
                    $this->summary['closed']++;
                }
                if ($isSubmitted && !$isGraded) {
                    $this->summary['submitted']++;
                }
                if ($isGraded) {
                    $this->summary['graded']++;
                }
            }
        }

        usort($this->assignments, function ($a, $b) {
            if ($a['deadline'] === null && $b['deadline'] === null) return 0;
            if ($a['deadline'] === null) return 1;
            if ($b['deadline'] === null) return -1;
            return $a['deadline'] <=> $b['deadline'];
        });
    }

    public function openModal($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $this->selectedAssignmentId = $assignment->id;
        $this->selectedAssignmentTitle = $assignment->title;
        $this->selectedCourseId = $assignment->course_id;
        $this->file = null;
        $this->notes = '';
        $this->showModal = true;
        $this->showSuccess = false;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedAssignmentId = null;
        $this->file = null;
        $this->notes = '';
    }

    public function submitAssignment()
    {
        $this->validate([
            'file' => 'required|file|max:10240',
            'notes' => 'nullable|string|max:1000',
        ], [
            'file.required' => 'File wajib diupload.',
            'file.max' => 'Ukuran file maksimal 10MB.',
        ]);

        $this->isSubmitting = true;

        $user = Auth::user();
        $filePath = $this->file->store('submissions', 'public');

        $submission = Submission::updateOrCreate(
            ['assignment_id' => $this->selectedAssignmentId, 'user_id' => $user->id],
            [
                'file_path' => $filePath,
                'notes' => $this->notes,
                'submitted_at' => now(),
            ]
        );

        // Prepare success data
        $this->successData = [
            'assignment_id' => $this->selectedAssignmentId,
            'course_id' => $this->selectedCourseId,
            'assignment_title' => $this->selectedAssignmentTitle,
            'file_path' => $filePath,
            'file_name' => $this->file->getClientOriginalName(),
            'file_size' => round($this->file->getSize() / 1024, 1) . ' KB',
            'submitted_at' => now()->format('d M Y H:i:s'),
            'notes' => $this->notes,
        ];

        $this->showModal = false;
        $this->showSuccess = true;
        $this->isSubmitting = false;
        $this->activeTab = 'submitted';

        // Reload assignments data
        $this->loadAssignments();
    }

    public function goToDetail()
    {
        if ($this->successData) {
            return redirect()->route('assignments.show', [
                $this->successData['course_id'],
                $this->successData['assignment_id'],
            ]);
        }
    }

    public function stayOnPage()
    {
        $this->showSuccess = false;
        $this->successData = null;
    }

    public function render()
    {
        return view('livewire.my-assignments');
    }
}
