<?php

namespace App\Livewire;

use App\Models\Schedule;
use App\Models\Course;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ScheduleManager extends Component
{
    public $showForm = false;
    public $editingId = null;

    public $course_id = '';
    public $day = 'senin';
    public $start_time = '08:00';
    public $end_time = '09:30';
    public $room = '';
    public $building = '';
    public $semester = '';

    public $courses = [];
    public $semesters = [];

    public function mount()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            $this->courses = Course::all();
        } else {
            $this->courses = Course::where('dosen_id', $user->id)->get();
        }
        $this->semesters = Semester::orderBy('code', 'desc')->get();
        $active = Semester::active()->first();
        $this->semester = $active?->name ?? '';
    }

    public function create()
    {
        $this->reset(['course_id', 'day', 'start_time', 'end_time', 'room', 'building', 'semester', 'editingId']);
        $this->start_time = '08:00';
        $this->end_time = '09:30';
        $this->day = 'senin';
        $active = Semester::active()->first();
        $this->semester = $active?->name ?? '';
        $this->showForm = true;
    }

    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        $this->editingId = $schedule->id;
        $this->course_id = $schedule->course_id;
        $this->day = $schedule->day;
        $this->start_time = $schedule->start_time;
        $this->end_time = $schedule->end_time;
        $this->room = $schedule->room;
        $this->building = $schedule->building;
        $this->semester = $schedule->semester;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'course_id' => 'required|exists:courses,id',
            'day' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room' => 'nullable|string|max:50',
            'building' => 'nullable|string|max:100',
            'semester' => 'required|string|max:50',
        ]);

        $data = [
            'course_id' => $this->course_id,
            'day' => $this->day,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'room' => $this->room,
            'building' => $this->building,
            'semester' => $this->semester,
        ];

        if ($this->editingId) {
            Schedule::findOrFail($this->editingId)->update($data);
            session()->flash('message', 'Jadwal berhasil diperbarui.');
        } else {
            Schedule::create($data);
            session()->flash('message', 'Jadwal berhasil ditambahkan.');
        }

        $this->resetForm();
    }

    public function delete($id)
    {
        Schedule::findOrFail($id)->delete();
        session()->flash('message', 'Jadwal berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['course_id', 'day', 'start_time', 'end_time', 'room', 'building', 'semester', 'editingId', 'showForm']);
    }

    public function render()
    {
        $schedules = Schedule::with('course')
            ->get()
            ->sortBy(fn($s) => array_search($s->day, ['senin','selasa','rabu','kamis','jumat','sabtu']))
            ->sortBy('start_time')
            ->values();

        return view('livewire.schedule-manager', compact('schedules'));
    }
}
