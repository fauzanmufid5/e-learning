<?php

namespace App\Livewire;

use App\Models\Course;
use App\Models\Module;
use App\Models\Material;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class MaterialManager extends Component
{
    use WithFileUploads;

    public $courseId;
    public $moduleId;
    public $title;
    public $description;
    public $type = 'document';
    public $file;
    public $url;
    public $editingMaterialId = null;
    public $showForm = false;
    public $uploadProgress = 0;

    protected $rules = [
        'title' => 'required|string|max:255',
        'moduleId' => 'required|exists:modules,id',
        'type' => 'required|in:document,video,link,file',
        'description' => 'nullable|string',
        'url' => 'nullable|url',
    ];

    public function mount($courseId)
    {
        $this->courseId = $courseId;
    }

    public function create($moduleId)
    {
        $this->reset(['title', 'description', 'type', 'file', 'url', 'editingMaterialId']);
        $this->moduleId = $moduleId;
        $this->showForm = true;
    }

    public function edit($materialId)
    {
        $material = Material::findOrFail($materialId);
        $this->editingMaterialId = $material->id;
        $this->moduleId = $material->module_id;
        $this->title = $material->title;
        $this->description = $material->description;
        $this->type = $material->type;
        $this->url = $material->url;
        $this->showForm = true;
    }

    public function save()
    {
        $fileRules = 'nullable|file|max:204800';
        if ($this->type === 'video') {
            $fileRules .= '|mimes:mp4,mov,avi,wmv,webm';
        } elseif ($this->type === 'document') {
            $fileRules .= '|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt';
        }

        $this->validate(array_merge($this->rules, ['file' => $fileRules]));

        $data = [
            'module_id' => $this->moduleId,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'url' => $this->url,
        ];

        if ($this->file) {
            if ($this->editingMaterialId) {
                $old = Material::find($this->editingMaterialId);
                if ($old->file_path) {
                    Storage::disk('public')->delete($old->file_path);
                }
            }
            $data['file_path'] = $this->file->store('materials', 'public');
            $data['file_type'] = $this->file->getClientOriginalExtension();
            $data['file_size'] = $this->file->getSize();
        }

        if ($this->editingMaterialId) {
            Material::findOrFail($this->editingMaterialId)->update($data);
            session()->flash('message', 'Materi berhasil diperbarui.');
        } else {
            $lastOrder = Material::where('module_id', $this->moduleId)->max('order') ?? 0;
            $data['order'] = $lastOrder + 1;
            Material::create($data);
            session()->flash('message', 'Materi berhasil ditambahkan.');
        }

        $this->reset(['title', 'description', 'type', 'file', 'url', 'editingMaterialId', 'showForm', 'moduleId', 'uploadProgress']);
    }

    public function delete($id)
    {
        $material = Material::findOrFail($id);
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }
        $material->delete();
        session()->flash('message', 'Materi berhasil dihapus.');
    }

    public function getFileIcon($type)
    {
        return match ($type) {
            'pdf' => 'fas fa-file-pdf',
            'doc', 'docx' => 'fas fa-file-word',
            'xls', 'xlsx' => 'fas fa-file-excel',
            'ppt', 'pptx' => 'fas fa-file-powerpoint',
            'mp4', 'mov', 'avi', 'webm' => 'fas fa-file-video',
            default => 'fas fa-file',
        };
    }

    public function render()
    {
        $course = Course::with('modules.materials')->findOrFail($this->courseId);
        $modules = $course->modules;
        return view('livewire.material-manager', compact('course', 'modules'));
    }
}
