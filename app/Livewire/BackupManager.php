<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use Livewire\Component;

class BackupManager extends Component
{
    public $message = null;
    public $error = null;

    public function mount()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
    }

    public function runBackup()
    {
        if (!Artisan::has('backup:run')) {
            $this->error = 'Fitur backup belum tersedia. Install spatie/laravel-backup terlebih dahulu.';
            return;
        }
        try {
            $exitCode = Artisan::call('backup:run');
            if ($exitCode === 0) {
                $this->message = 'Backup berhasil dibuat.';
            } else {
                $this->error = 'Backup gagal: ' . Artisan::output();
            }
        } catch (\Exception $e) {
            $this->error = 'Error: ' . $e->getMessage();
        }
    }

    public function render()
    {
        $backupFiles = [];
        $backupPath = storage_path('app/backup');
        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0755, true);
        }
        if (is_dir($backupPath)) {
            $files = glob($backupPath . '/*.zip');
            foreach ($files as $file) {
                $backupFiles[] = [
                    'name' => basename($file),
                    'size' => round(filesize($file) / 1024 / 1024, 2),
                    'date' => date('Y-m-d H:i:s', filemtime($file)),
                ];
            }
            rsort($backupFiles);
        }

        return view('livewire.backup-manager', compact('backupFiles'));
    }
}
