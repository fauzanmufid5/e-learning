<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $isDosen = false;

    #[Url(as: 'role')]
    public $role = '';
    public $name, $email, $password, $role_input, $nim, $nidn, $phone;
    public $editingUserId = null;
    public $showForm = false;

    public function mount()
    {
        $this->isDosen = Auth::user()->isDosen();
        if ($this->isDosen && !$this->role) {
            $this->role = 'mahasiswa';
        }
    }

    public function create()
    {
        $this->reset(['name', 'email', 'password', 'role_input', 'nim', 'nidn', 'phone', 'editingUserId']);
        $this->role_input = 'mahasiswa';
        $this->showForm = true;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role_input = $user->role;
        $this->nim = $user->nim;
        $this->nidn = $user->nidn;
        $this->phone = $user->phone;
        $this->password = '';
        $this->showForm = true;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . ($this->editingUserId ?? ''),
            'role_input' => 'required|in:admin,dosen,mahasiswa',
            'nim' => 'nullable|string|max:20|unique:users,nim,' . ($this->editingUserId ?? ''),
            'nidn' => 'nullable|string|max:20|unique:users,nidn,' . ($this->editingUserId ?? ''),
            'phone' => 'nullable|string|max:20',
        ];

        if (!$this->editingUserId || $this->password) {
            $rules['password'] = 'required|string|min:8';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role_input,
            'nim' => $this->nim,
            'nidn' => $this->nidn,
            'phone' => $this->phone,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->editingUserId) {
            User::findOrFail($this->editingUserId)->update($data);
            session()->flash('message', 'User berhasil diperbarui.');
        } else {
            $data['password'] = Hash::make($this->password);
            User::create($data);
            session()->flash('message', 'User berhasil ditambahkan.');
        }

        $this->resetForm();
    }

    public function delete($id)
    {
        User::findOrFail($id)->delete();
        session()->flash('message', 'User berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['name', 'email', 'password', 'role_input', 'nim', 'nidn', 'phone', 'editingUserId', 'showForm']);
    }

    public function render()
    {
        $query = User::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('nim', 'like', '%' . $this->search . '%')
                  ->orWhere('nidn', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->role) {
            $query->where('role', $this->role);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.user-management', compact('users'));
    }
}
