<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Module;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ModuleManager extends Component
{
    public $courseId;
    public $title;
    public $description;
    public $editingModuleId = null;
    public $showForm = false;

    public function mount($courseId)
    {
        $this->courseId = $courseId;
    }

    public function create()
    {
        $this->reset(['title', 'description', 'editingModuleId']);
        $this->showForm = true;
    }

    public function edit($id)
    {
        $module = Module::findOrFail($id);
        $this->editingModuleId = $module->id;
        $this->title = $module->title;
        $this->description = $module->description;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($this->editingModuleId) {
            $module = Module::findOrFail($this->editingModuleId);
            $module->update([
                'title' => $this->title,
                'description' => $this->description,
            ]);
            session()->flash('message', 'Modul berhasil diperbarui.');
        } else {
            $lastOrder = Module::where('course_id', $this->courseId)->max('order') ?? 0;
            Module::create([
                'course_id' => $this->courseId,
                'title' => $this->title,
                'description' => $this->description,
                'order' => $lastOrder + 1,
            ]);
            session()->flash('message', 'Modul berhasil ditambahkan.');
        }

        $this->reset(['title', 'description', 'editingModuleId', 'showForm']);
    }

    public function delete($id)
    {
        Module::findOrFail($id)->delete();
        session()->flash('message', 'Modul berhasil dihapus.');
    }

    public function render()
    {
        $course = Course::with('modules.materials')->findOrFail($this->courseId);
        return view('livewire.module-manager', compact('course'));
    }
}
