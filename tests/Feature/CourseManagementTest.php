<?php

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Livewire\Livewire;

test('course list displays courses for admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Course::factory()->count(3)->create(['dosen_id' => User::factory()->create(['role' => 'dosen'])->id]);

    Livewire::actingAs($admin)
        ->test(\App\Livewire\CourseList::class);
});

test('course list displays enrolled courses for mahasiswa', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    Enrollment::factory()->create(['user_id' => $mahasiswa->id, 'course_id' => $course->id]);

    Livewire::actingAs($mahasiswa)
        ->test(\App\Livewire\CourseList::class);
});

test('admin can create a course', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $dosen = User::factory()->create(['role' => 'dosen']);

    Livewire::actingAs($admin)
        ->test(\App\Livewire\CourseCreate::class)
        ->set('code', 'IF999')
        ->set('name', 'Test Course')
        ->set('credits', 3)
        ->set('dosen_id', $dosen->id)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('courses', ['code' => 'IF999', 'name' => 'Test Course']);
});

test('dosen can create a course', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);

    Livewire::actingAs($dosen)
        ->test(\App\Livewire\CourseCreate::class)
        ->set('code', 'IF888')
        ->set('name', 'Dosen Course')
        ->set('credits', 3)
        ->set('dosen_id', $dosen->id)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('courses', ['code' => 'IF888']);
});

test('course detail shows course information', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id, 'code' => 'IF101', 'name' => 'Pemrograman Web']);

    Livewire::actingAs($admin)
        ->test(\App\Livewire\CourseDetail::class, ['courseId' => $course->id])
        ->assertSee('IF101')
        ->assertSee('Pemrograman Web');
});

test('enrolled student can see course detail', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    Enrollment::factory()->create(['user_id' => $mahasiswa->id, 'course_id' => $course->id]);

    Livewire::actingAs($mahasiswa)
        ->test(\App\Livewire\CourseDetail::class, ['courseId' => $course->id]);
});
