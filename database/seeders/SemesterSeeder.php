<?php

namespace Database\Seeders;

use App\Models\Semester;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        Semester::create([
            'name' => 'Ganjil 2025/2026',
            'code' => '20251',
            'start_date' => '2025-09-01',
            'end_date' => '2026-01-31',
            'is_active' => true,
        ]);

        Semester::create([
            'name' => 'Genap 2025/2026',
            'code' => '20252',
            'start_date' => '2026-02-01',
            'end_date' => '2026-06-30',
            'is_active' => false,
        ]);

        Semester::create([
            'name' => 'Ganjil 2026/2027',
            'code' => '20261',
            'start_date' => '2026-09-01',
            'end_date' => '2027-01-31',
            'is_active' => false,
        ]);
    }
}
