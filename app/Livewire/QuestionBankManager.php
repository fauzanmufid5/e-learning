<?php

namespace App\Livewire;

use App\Models\QuestionBank;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class QuestionBankManager extends Component
{
    public $showForm = false;
    public $editingId = null;
    public $search = '';
    public $filterCourse = '';
    public $filterDifficulty = '';

    public $course_id = null;
    public $category = '';
    public $question = '';
    public $type = 'multiple_choice';
    public $options = ['', '', '', ''];
    public $answer = '';
    public $difficulty = 'sedang';

    public $courses = [];

    public function mount()
    {
        $user = Auth::user();
        $this->courses = Course::where('dosen_id', $user->id)->get();
    }

    public function create()
    {
        $this->reset(['course_id', 'category', 'question', 'options', 'answer', 'difficulty', 'editingId']);
        $this->options = ['', '', '', ''];
        $this->type = 'multiple_choice';
        $this->difficulty = 'sedang';
        $this->showForm = true;
    }

    public function edit($id)
    {
        $item = QuestionBank::findOrFail($id);
        $this->editingId = $item->id;
        $this->course_id = $item->course_id;
        $this->category = $item->category;
        $this->question = $item->question;
        $this->type = $item->type;
        $this->options = array_merge($item->options ?? ['', '', '', ''], array_fill(0, 4, ''));
        $this->options = array_slice($this->options, 0, 4);
        $this->answer = $item->answer;
        $this->difficulty = $item->difficulty;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'category' => 'required|string|max:255',
            'question' => 'required|string',
            'answer' => 'required|string|max:255',
            'difficulty' => 'required|in:mudah,sedang,sulit',
            'course_id' => 'nullable|exists:courses,id',
        ]);

        $filteredOptions = array_values(array_filter($this->options, fn($o) => trim($o) !== ''));

        $data = [
            'dosen_id' => Auth::id(),
            'course_id' => $this->course_id ?: null,
            'category' => $this->category,
            'question' => $this->question,
            'type' => $this->type,
            'options' => count($filteredOptions) > 0 ? $filteredOptions : null,
            'answer' => $this->answer,
            'difficulty' => $this->difficulty,
        ];

        if ($this->editingId) {
            QuestionBank::findOrFail($this->editingId)->update($data);
            session()->flash('message', 'Soal berhasil diperbarui.');
        } else {
            QuestionBank::create($data);
            session()->flash('message', 'Soal berhasil ditambahkan.');
        }

        $this->resetForm();
    }

    public function delete($id)
    {
        QuestionBank::findOrFail($id)->delete();
        session()->flash('message', 'Soal berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['course_id', 'category', 'question', 'options', 'answer', 'difficulty', 'editingId', 'showForm']);
    }

    public function render()
    {
        $user = Auth::user();
        $query = QuestionBank::with('course')->where('dosen_id', $user->id);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('question', 'like', '%' . $this->search . '%')
                  ->orWhere('category', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterCourse) {
            $query->where('course_id', $this->filterCourse);
        }

        if ($this->filterDifficulty) {
            $query->where('difficulty', $this->filterDifficulty);
        }

        $questions = $query->latest()->get();

        return view('livewire.question-bank-manager', compact('questions'));
    }
}
