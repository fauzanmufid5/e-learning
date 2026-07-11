<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Material;
use App\Models\Assignment;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $course1 = Course::create([
            'code' => 'IF101',
            'name' => 'Pemrograman Web',
            'description' => 'Mata kuliah ini membahas konsep dan implementasi pengembangan aplikasi web menggunakan HTML, CSS, JavaScript, dan PHP.',
            'credits' => 3,
            'semester' => 'Ganjil 2025/2026',
            'dosen_id' => 2,
        ]);

        $course2 = Course::create([
            'code' => 'IF201',
            'name' => 'Basis Data',
            'description' => 'Mata kuliah ini membahas konsep perancangan dan implementasi basis data menggunakan MySQL.',
            'credits' => 3,
            'semester' => 'Ganjil 2025/2026',
            'dosen_id' => 3,
        ]);

        Enrollment::create(['user_id' => 4, 'course_id' => 1]);
        Enrollment::create(['user_id' => 5, 'course_id' => 1]);
        Enrollment::create(['user_id' => 6, 'course_id' => 1]);
        Enrollment::create(['user_id' => 4, 'course_id' => 2]);
        Enrollment::create(['user_id' => 5, 'course_id' => 2]);

        $module1 = Module::create([
            'course_id' => 1,
            'title' => 'Pengantar HTML & CSS',
            'description' => 'Dasar-dasar HTML5 dan CSS3',
            'order' => 1,
        ]);

        Module::create([
            'course_id' => 1,
            'title' => 'JavaScript Dasar',
            'description' => 'Fundamental JavaScript untuk web',
            'order' => 2,
        ]);

        Material::create([
            'module_id' => $module1->id,
            'title' => 'Pendahuluan HTML',
            'description' => 'Dokumen HTML pertama',
            'type' => 'document',
            'file_type' => 'pdf',
            'url' => null,
            'order' => 1,
        ]);

        Assignment::create([
            'course_id' => 1,
            'title' => 'Membuat Landing Page',
            'description' => 'Buat landing page sederhana menggunakan HTML dan CSS',
            'deadline' => now()->addDays(14),
            'max_score' => 100,
        ]);
    }
}
