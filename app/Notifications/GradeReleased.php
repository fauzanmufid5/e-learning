<?php

namespace App\Notifications;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GradeReleased extends Notification
{
    use Queueable;

    public Submission $submission;

    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'submission_id' => $this->submission->id,
            'assignment_id' => $this->submission->assignment_id,
            'course_id' => $this->submission->assignment->course_id,
            'assignment_title' => $this->submission->assignment->title,
            'score' => $this->submission->score,
            'message' => 'Nilai tugas "' . $this->submission->assignment->title . '" telah dirilis: ' . $this->submission->score,
        ];
    }
}
