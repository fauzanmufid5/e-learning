<?php

namespace App\Livewire;

use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DosenMaterialOverview extends Component
{
    public $courses = [];

    public function mount()
    {
        $user = Auth::user();
        $this->courses = Course::where('dosen_id', $user->id)
            ->with(['modules.materials'])
            ->get()
            ->map(fn($course) => [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'modules' => $course->modules,
                'total_modules' => $course->modules->count(),
                'total_materials' => $course->modules->sum(fn($m) => $m->materials->count()),
            ]);
    }

    public function render()
    {
        return view('livewire.dosen-material-overview');
    }
}
