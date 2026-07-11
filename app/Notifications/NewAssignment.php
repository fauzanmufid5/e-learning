<?php

namespace App\Notifications;

use App\Models\Assignment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAssignment extends Notification
{
    use Queueable;

    public Assignment $assignment;

    public function __construct(Assignment $assignment)
    {
        $this->assignment = $assignment;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'assignment_id' => $this->assignment->id,
            'course_id' => $this->assignment->course_id,
            'course_name' => $this->assignment->course->name,
            'title' => $this->assignment->title,
            'deadline' => $this->assignment->deadline?->format('Y-m-d H:i'),
            'message' => 'Tugas baru: ' . $this->assignment->title,
        ];
    }
}
