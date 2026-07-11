<?php

namespace App\Livewire;

use App\Models\Submission;
use App\Models\ForumThread;
use App\Models\ForumReply;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ActivityLog extends Component
{
    public $activities = [];

    public function mount()
    {
        $user = Auth::user();
        $activities = [];

        if ($user->isMahasiswa()) {
            $submissions = Submission::where('user_id', $user->id)
                ->with('assignment.course')->latest()->take(20)->get();

            foreach ($submissions as $sub) {
                $activities[] = [
                    'type' => 'submission',
                    'icon' => 'document',
                    'color' => 'primary',
                    'text' => "Mengumpulkan tugas: {$sub->assignment->title}",
                    'course' => $sub->assignment->course->name ?? '-',
                    'time' => $sub->submitted_at ?? $sub->created_at,
                ];
            }

            $threads = ForumThread::where('user_id', $user->id)
                ->with('course')->latest()->take(10)->get();

            foreach ($threads as $thread) {
                $activities[] = [
                    'type' => 'forum',
                    'icon' => 'chat',
                    'color' => 'emerald',
                    'text' => "Membuat forum: {$thread->title}",
                    'course' => $thread->course->name ?? '-',
                    'time' => $thread->created_at,
                ];
            }

            $attempts = QuizAttempt::where('user_id', $user->id)
                ->with('quiz.course')->latest()->take(10)->get();

            foreach ($attempts as $att) {
                $activities[] = [
                    'type' => 'quiz',
                    'icon' => 'check',
                    'color' => 'amber',
                    'text' => "Mengerjakan kuis: {$att->quiz->title}" . ($att->score ? " (skor: {$att->score})" : ''),
                    'course' => $att->quiz->course->name ?? '-',
                    'time' => $att->created_at,
                ];
            }
        } elseif ($user->isDosen()) {
            $submissions = Submission::whereHas('assignment.course', fn($q) => $q->where('dosen_id', $user->id))
                ->with('assignment.course', 'user')->latest()->take(20)->get();

            foreach ($submissions as $sub) {
                $activities[] = [
                    'type' => 'grading',
                    'icon' => 'pencil',
                    'color' => 'orange',
                    'text' => ($sub->score ? "Menilai" : "Menerima pengumpulan") . ": {$sub->user->name} - {$sub->assignment->title}",
                    'course' => $sub->assignment->course->name ?? '-',
                    'time' => $sub->graded_at ?? $sub->created_at,
                ];
            }
        } else {
            $submissions = Submission::with('assignment.course', 'user')
                ->latest()->take(20)->get();

            foreach ($submissions as $sub) {
                $activities[] = [
                    'type' => 'submission',
                    'icon' => 'document',
                    'color' => 'primary',
                    'text' => "{$sub->user->name} mengumpulkan: {$sub->assignment->title}",
                    'course' => $sub->assignment->course->name ?? '-',
                    'time' => $sub->created_at,
                ];
            }
        }

        usort($activities, fn($a, $b) => $b['time'] <=> $a['time']);
        $this->activities = array_slice($activities, 0, 30);
    }

    public function render()
    {
        return view('livewire.activity-log');
    }
}
