<?php

namespace App\Livewire;

use App\Models\Schedule;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DosenSchedule extends Component
{
    public $schedules = [];
    public $activeSemester = null;

    public function mount()
    {
        $user = Auth::user();
        $this->activeSemester = Semester::active()->first();
        $semesterName = $this->activeSemester?->name;

        $courseIds = $user->coursesTaught()->pluck('courses.id')->toArray();

        $this->schedules = Schedule::with('course')
            ->whereIn('course_id', $courseIds)
            ->when($semesterName, fn($q) => $q->where('semester', $semesterName))
            ->orderByRaw("FIELD(day, 'senin','selasa','rabu','kamis','jumat','sabtu')")
            ->orderBy('start_time')
            ->get();
    }

    public function render()
    {
        return view('livewire.dosen-schedule');
    }
}
