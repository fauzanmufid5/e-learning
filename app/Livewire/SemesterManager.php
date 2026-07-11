<?php

namespace App\Livewire;

use App\Models\Semester;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SemesterManager extends Component
{
    public $showForm = false;
    public $editingId = null;
    public $name = '';
    public $code = '';
    public $start_date = '';
    public $end_date = '';

    public function mount()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
    }

    public function create()
    {
        $this->reset(['name', 'code', 'start_date', 'end_date', 'editingId']);
        $this->showForm = true;
    }

    public function edit($id)
    {
        $semester = Semester::findOrFail($id);
        $this->editingId = $semester->id;
        $this->name = $semester->name;
        $this->code = $semester->code;
        $this->start_date = $semester->start_date->format('Y-m-d');
        $this->end_date = $semester->end_date->format('Y-m-d');
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:semesters,code,' . ($this->editingId ?? ''),
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $data = [
            'name' => $this->name,
            'code' => $this->code,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ];

        if ($this->editingId) {
            Semester::findOrFail($this->editingId)->update($data);
            session()->flash('message', 'Semester berhasil diperbarui.');
        } else {
            Semester::create($data);
            session()->flash('message', 'Semester berhasil ditambahkan.');
        }

        $this->resetForm();
    }

    public function activate($id)
    {
        $semester = Semester::findOrFail($id);
        $semester->activate();
        session()->flash('message', "Semester '{$semester->name}' diaktifkan.");
    }

    public function delete($id)
    {
        Semester::findOrFail($id)->delete();
        session()->flash('message', 'Semester berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['name', 'code', 'start_date', 'end_date', 'editingId', 'showForm']);
    }

    public function render()
    {
        $semesters = Semester::orderBy('code', 'desc')->get();
        return view('livewire.semester-manager', compact('semesters'));
    }
}
