<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Settings extends Component
{
    public $appName;
    public $appUrl;
    public $sessionLifetime;
    public $message = null;

    public function mount()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $this->appName = config('app.name');
        $this->appUrl = config('app.url');
        $this->sessionLifetime = config('session.lifetime');
    }

    public function save()
    {
        $this->validate([
            'appName' => 'required|string|max:255',
            'appUrl' => 'required|url',
            'sessionLifetime' => 'required|integer|min:1|max:1440',
        ]);

        $envPath = base_path('.env');
        $env = file_get_contents($envPath);

        $env = preg_replace('/^APP_NAME=.*/m', 'APP_NAME="' . str_replace('"', '', $this->appName) . '"', $env);
        $env = preg_replace('/^APP_URL=.*/m', 'APP_URL=' . $this->appUrl, $env);
        $env = preg_replace('/^SESSION_LIFETIME=.*/m', 'SESSION_LIFETIME=' . $this->sessionLifetime, $env);

        file_put_contents($envPath, $env);

        $this->message = 'Pengaturan berhasil disimpan.';
    }

    public function render()
    {
        return view('livewire.settings');
    }
}
