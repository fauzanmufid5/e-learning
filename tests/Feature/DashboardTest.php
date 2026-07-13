<?php

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Livewire\Livewire;

test('admin dashboard shows system statistics', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Course::factory()->count(3)->create(['dosen_id' => User::factory()->create(['role' => 'dosen'])->id]);
    User::factory()->count(5)->create(['role' => 'mahasiswa']);

    Livewire::actingAs($admin)
        ->test(\App\Livewire\Dashboard::class)
        ->assertSet('totalCourses', 3)
        ->assertSet('totalStudents', 5);
});

test('dosen dashboard shows own courses', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $otherDosen = User::factory()->create(['role' => 'dosen']);
    Course::factory()->count(2)->create(['dosen_id' => $dosen->id]);
    Course::factory()->create(['dosen_id' => $otherDosen->id]);

    Livewire::actingAs($dosen)
        ->test(\App\Livewire\Dashboard::class)
        ->assertSet('myCourses', function ($courses) {
            return $courses->count() === 2;
        });
});

test('mahasiswa dashboard shows enrolled courses and progress', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course1 = Course::factory()->create(['dosen_id' => $dosen->id]);
    $course2 = Course::factory()->create(['dosen_id' => $dosen->id]);
    Enrollment::factory()->create(['user_id' => $mahasiswa->id, 'course_id' => $course1->id]);
    Enrollment::factory()->create(['user_id' => $mahasiswa->id, 'course_id' => $course2->id]);

    Livewire::actingAs($mahasiswa)
        ->test(\App\Livewire\Dashboard::class)
        ->assertSet('myCourses', function ($courses) {
            return $courses->count() === 2;
        });
});
