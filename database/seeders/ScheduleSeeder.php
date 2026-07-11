<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\Course;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $pw = Course::where('code', 'IF101')->first();
        $bd = Course::where('code', 'IF201')->first();

        if ($pw) {
            Schedule::create([
                'course_id' => $pw->id,
                'day' => 'senin',
                'start_time' => '08:00',
                'end_time' => '09:30',
                'room' => 'R301',
                'building' => 'Gedung Teknik',
                'semester' => 'Ganjil 2025/2026',
            ]);

            Schedule::create([
                'course_id' => $pw->id,
                'day' => 'rabu',
                'start_time' => '10:00',
                'end_time' => '11:30',
                'room' => 'Lab 2',
                'building' => 'Gedung Teknik',
                'semester' => 'Ganjil 2025/2026',
            ]);

            Schedule::create([
                'course_id' => $pw->id,
                'day' => 'jumat',
                'start_time' => '10:00',
                'end_time' => '11:30',
                'room' => 'R301',
                'building' => 'Gedung Teknik',
                'semester' => 'Ganjil 2025/2026',
            ]);
        }

        if ($bd) {
            Schedule::create([
                'course_id' => $bd->id,
                'day' => 'selasa',
                'start_time' => '13:00',
                'end_time' => '14:30',
                'room' => 'R401',
                'building' => 'Gedung Teknik',
                'semester' => 'Ganjil 2025/2026',
            ]);

            Schedule::create([
                'course_id' => $bd->id,
                'day' => 'kamis',
                'start_time' => '08:00',
                'end_time' => '09:30',
                'room' => 'Lab Basis Data',
                'building' => 'Gedung Teknik',
                'semester' => 'Ganjil 2025/2026',
            ]);

            Schedule::create([
                'course_id' => $bd->id,
                'day' => 'jumat',
                'start_time' => '13:00',
                'end_time' => '14:30',
                'room' => 'R401',
                'building' => 'Gedung Teknik',
                'semester' => 'Ganjil 2025/2026',
            ]);
        }
    }
}
