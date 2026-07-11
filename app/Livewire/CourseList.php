<?php

namespace App\Livewire;

use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class CourseList extends Component
{
    use WithPagination;

    public $search = '';

    public function deleteCourse($id)
    {
        $course = Course::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $course->dosen_id !== Auth::id()) {
            abort(403);
        }
        $course->delete();
        session()->flash('message', 'Mata kuliah berhasil dihapus.');
    }

    public function render()
    {
        $user = Auth::user();
        $query = Course::with('dosen', 'enrollments');

        if ($user->role === 'dosen') {
            $query->where('dosen_id', $user->id);
        } elseif ($user->role === 'mahasiswa') {
            $courseIds = $user->enrolledCourses()->pluck('courses.id');
            $query->whereIn('id', $courseIds);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('code', 'like', '%' . $this->search . '%');
            });
        }

        $courses = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.course-list', ['courses' => $courses]);
    }
}
