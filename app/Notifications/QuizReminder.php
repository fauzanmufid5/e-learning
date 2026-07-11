<?php

namespace App\Notifications;

use App\Models\Quiz;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuizReminder extends Notification
{
    use Queueable;

    public Quiz $quiz;

    public function __construct(Quiz $quiz)
    {
        $this->quiz = $quiz;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'quiz_id' => $this->quiz->id,
            'course_id' => $this->quiz->course_id,
            'course_name' => $this->quiz->course->name,
            'title' => $this->quiz->title,
            'start_time' => $this->quiz->start_time?->format('Y-m-d H:i'),
            'end_time' => $this->quiz->end_time?->format('Y-m-d H:i'),
            'message' => 'Quiz: ' . $this->quiz->title . ' akan dimulai',
        ];
    }
}
