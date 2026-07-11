<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DosenSubmissions extends Component
{
    public $submissions = [];
    public $stats = [
        'total' => 0,
        'graded' => 0,
        'ungraded' => 0,
    ];

    public function mount()
    {
        $user = Auth::user();

        $submissions = Submission::whereHas('assignment.course', fn($q) => $q->where('dosen_id', $user->id))
            ->with(['assignment.course', 'user'])
            ->orderBy('submitted_at', 'desc')
            ->get();

        foreach ($submissions as $sub) {
            $this->submissions[] = [
                'id' => $sub->id,
                'student' => $sub->user->name,
                'nim' => $sub->user->nim ?? '-',
                'assignment' => $sub->assignment->title,
                'course' => $sub->assignment->course->name,
                'course_id' => $sub->assignment->course_id,
                'assignment_id' => $sub->assignment_id,
                'submitted_at' => $sub->submitted_at,
                'score' => $sub->score,
                'feedback' => $sub->feedback,
                'max_score' => $sub->assignment->max_score,
                'file_path' => $sub->file_path,
            ];

            $this->stats['total']++;
            if ($sub->score !== null) {
                $this->stats['graded']++;
            } else {
                $this->stats['ungraded']++;
            }
        }
    }

    public function render()
    {
        return view('livewire.dosen-submissions');
    }
}
