<?php

namespace App\Livewire;

use App\Models\Schedule;
use App\Models\Course;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class StudentSchedule extends Component
{
    public $schedules = [];
    public $activeSemester = null;

    public function mount()
    {
        $user = Auth::user();
        $this->activeSemester = Semester::active()->first();
        $semesterName = $this->activeSemester?->name;

        $enrolledCourseIds = $user->enrolledCourses()->pluck('courses.id')->toArray();

        $this->schedules = Schedule::with('course')
            ->whereIn('course_id', $enrolledCourseIds)
            ->when($semesterName, fn($q) => $q->where('semester', $semesterName))
            ->get()
            ->sortBy(fn($s) => array_search($s->day, ['senin','selasa','rabu','kamis','jumat','sabtu']))
            ->sortBy('start_time')
            ->values();
    }

    public function render()
    {
        return view('livewire.student-schedule');
    }
}
