<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\Submission;
use App\Notifications\GradeReleased;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Livewire\Component;

class SubmissionManager extends Component
{
    public $courseId;
    public $assignmentId;
    public $scores = [];
    public $feedbacks = [];
    public $selectedSubmissionId = null;

    public function mount($courseId, $assignmentId)
    {
        $this->courseId = $courseId;
        $this->assignmentId = $assignmentId;
    }

    public function selectSubmission($submissionId)
    {
        $this->selectedSubmissionId = $submissionId;
        $submission = Submission::find($submissionId);
        if ($submission) {
            $this->scores[$submissionId] = $submission->score;
            $this->feedbacks[$submissionId] = $submission->feedback;
        }
    }

    public function saveGrade($submissionId)
    {
        $this->validate([
            "scores.$submissionId" => 'nullable|numeric|min:0',
        ]);

        $submission = Submission::findOrFail($submissionId);
        $submission->update([
            'score' => $this->scores[$submissionId] ?? null,
            'feedback' => $this->feedbacks[$submissionId] ?? null,
            'graded_at' => now(),
            'graded_by' => Auth::id(),
        ]);

        $submission->user->notify(new GradeReleased($submission));

        session()->flash('message', 'Nilai berhasil disimpan.');
        $this->selectedSubmissionId = null;
    }

    public function saveAllGrades()
    {
        foreach ($this->scores as $id => $score) {
            if ($score !== null || !empty($this->feedbacks[$id] ?? '')) {
                $submission = Submission::find($id);
                if ($submission) {
                    $submission->update([
                        'score' => $score,
                        'feedback' => $this->feedbacks[$id] ?? null,
                        'graded_at' => now(),
                        'graded_by' => Auth::id(),
                    ]);
                    $submission->user->notify(new GradeReleased($submission));
                }
            }
        }
        session()->flash('message', 'Semua nilai berhasil disimpan.');
    }

    public function exportGrades()
    {
        $assignment = Assignment::with(['submissions.user', 'course'])->findOrFail($this->assignmentId);

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="nilai_' . $assignment->title . '.csv"',
        ];

        $callback = function () use ($assignment) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['No', 'Nama', 'NIM', 'Waktu Kumpul', 'Nilai', 'Feedback']);

            foreach ($assignment->submissions as $index => $sub) {
                fputcsv($file, [
                    $index + 1,
                    $sub->user->name,
                    $sub->user->nim ?? '-',
                    $sub->submitted_at->format('Y-m-d H:i'),
                    $sub->score ?? '-',
                    $sub->feedback ?? '-',
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function render()
    {
        $assignment = Assignment::with(['submissions.user', 'course'])->findOrFail($this->assignmentId);
        $maxScore = $assignment->max_score;
        $submissions = $assignment->submissions;
        $gradedCount = $submissions->whereNotNull('score')->count();
        $totalCount = $submissions->count();
        $averageScore = $submissions->whereNotNull('score')->avg('score');

        return view('livewire.submission-manager', compact(
            'assignment', 'submissions', 'maxScore',
            'gradedCount', 'totalCount', 'averageScore'
        ));
    }
}
