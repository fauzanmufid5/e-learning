<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Backup database setiap hari jam 2 malam
Schedule::command('backup:clean')->daily();
Schedule::command('backup:run')->dailyAt('02:00');

// Bersihkan session yang sudah expired
Schedule::command('session:gc')->daily();
