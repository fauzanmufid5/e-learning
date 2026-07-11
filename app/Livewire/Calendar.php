<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\Quiz;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Calendar extends Component
{
    public $currentMonth;
    public $currentYear;
    public $monthName;
    public $days = [];
    public $events = [];
    public $selectedDate = null;
    public $selectedEvents = [];

    public function mount()
    {
        $this->currentMonth = now()->month;
        $this->currentYear = now()->year;
        $this->loadCalendar();
    }

    public function goToMonth($direction)
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->addMonths($direction);
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
        $this->loadCalendar();
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
        $this->selectedEvents = $this->events[$date] ?? [];
    }

    public function loadCalendar()
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1);
        $this->monthName = $date->format('F Y');

        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();
        $startOfCalendar = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $endOfCalendar = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        $user = Auth::user();
        $events = [];

        $assignments = Assignment::with('course')
            ->whereHas('course', function ($q) use ($user) {
                if ($user->isMahasiswa()) {
                    $q->whereHas('students', fn($sq) => $sq->where('user_id', $user->id));
                } elseif ($user->isDosen()) {
                    $q->where('dosen_id', $user->id);
                }
            })
            ->whereBetween('deadline', [$startOfMonth, $endOfMonth])
            ->get();

        foreach ($assignments as $a) {
            $key = $a->deadline?->format('Y-m-d');
            if ($key) {
                $events[$key][] = [
                    'type' => 'assignment',
                    'title' => $a->title,
                    'course' => $a->course->name,
                    'url' => route('assignments.show', [$a->course_id, $a->id]),
                    'time' => $a->deadline->format('H:i'),
                ];
            }
        }

        $quizzes = Quiz::with('course')
            ->whereHas('course', function ($q) use ($user) {
                if ($user->isMahasiswa()) {
                    $q->whereHas('students', fn($sq) => $sq->where('user_id', $user->id));
                } elseif ($user->isDosen()) {
                    $q->where('dosen_id', $user->id);
                }
            })
            ->where(function ($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('start_time', [$startOfMonth, $endOfMonth])
                  ->orWhereBetween('end_time', [$startOfMonth, $endOfMonth]);
            })
            ->get();

        foreach ($quizzes as $q) {
            $key = $q->start_time?->format('Y-m-d');
            if ($key) {
                $events[$key][] = [
                    'type' => 'quiz',
                    'title' => $q->title,
                    'course' => $q->course->name,
                    'url' => route('quizzes.index', $q->course_id),
                    'time' => $q->start_time->format('H:i'),
                ];
            }
        }

        $this->events = $events;
        $this->days = [];

        $cursor = $startOfCalendar->copy();
        while ($cursor->lte($endOfCalendar)) {
            $key = $cursor->format('Y-m-d');
            $this->days[] = [
                'date' => $cursor->day,
                'iso' => $key,
                'isToday' => $cursor->isToday(),
                'isCurrentMonth' => $cursor->month === $this->currentMonth,
                'hasEvents' => isset($events[$key]),
                'events' => $events[$key] ?? [],
            ];
            $cursor->addDay();
        }
    }

    public function render()
    {
        return view('livewire.calendar');
    }
}
