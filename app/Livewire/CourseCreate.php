<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseCreate extends Component
{
    public $code;
    public $name;
    public $description;
    public $credits = 3;
    public $semester;
    public $dosen_id;

    public function mount()
    {
        if (Auth::user()->role === 'mahasiswa') {
            abort(403);
        }
        $this->dosen_id = Auth::user()->role === 'dosen' ? Auth::id() : null;
    }

    public function save()
    {
        $this->validate([
            'code' => 'required|string|max:20|unique:courses,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:6',
            'semester' => 'nullable|string|max:20',
            'dosen_id' => 'required|exists:users,id',
        ]);

        Course::create([
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'credits' => $this->credits,
            'semester' => $this->semester,
            'dosen_id' => $this->dosen_id,
        ]);

        session()->flash('message', 'Mata kuliah berhasil dibuat.');
        $this->redirect(route('courses.index'), navigate: true);
    }

    public function render()
    {
        $dosens = User::where('role', 'dosen')->get();
        return view('livewire.course-create', ['dosens' => $dosens]);
    }
}
