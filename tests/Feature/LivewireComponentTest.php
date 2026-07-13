<?php

use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\Announcement;
use App\Models\Semester;
use Livewire\Livewire;

test('assignment list shows assignments for course', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    Assignment::factory()->count(3)->create(['course_id' => $course->id]);

    Livewire::actingAs($dosen)
        ->test(\App\Livewire\AssignmentList::class, ['courseId' => $course->id]);
});

test('dosen can create assignment', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);

    Livewire::actingAs($dosen)
        ->test(\App\Livewire\AssignmentCreate::class, ['courseId' => $course->id])
        ->set('title', 'Tugas Pemrograman 1')
        ->set('description', 'Buatlah program sederhana')
        ->set('deadline', now()->addDays(7)->format('Y-m-d H:i:s'))
        ->set('max_score', 100)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('assignments', [
        'course_id' => $course->id,
        'title' => 'Tugas Pemrograman 1',
    ]);
});

test('quiz list shows quizzes for course', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    Quiz::factory()->create(['course_id' => $course->id]);

    Livewire::actingAs($dosen)
        ->test(\App\Livewire\QuizList::class, ['courseId' => $course->id]);
});

test('dosen can create quiz with questions', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);

    Livewire::actingAs($dosen)
        ->test(\App\Livewire\QuizCreate::class, ['courseId' => $course->id])
        ->set('title', 'Kuis HTML')
        ->set('description', 'Kuis tentang HTML dasar')
        ->set('duration', 30)
        ->set('start_time', now()->format('Y-m-d H:i:s'))
        ->set('end_time', now()->addHour()->format('Y-m-d H:i:s'))
        ->set('questions', [
            ['type' => 'multiple_choice', 'question' => 'Apa itu HTML?', 'options' => ['Bahasa', 'Framework', 'Database', 'OS'], 'answer' => 'Bahasa', 'score' => 1],
        ])
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('quizzes', ['course_id' => $course->id, 'title' => 'Kuis HTML']);
});

test('student can view my assignments page', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

    Livewire::actingAs($mahasiswa)
        ->test(\App\Livewire\MyAssignments::class);
});

test('submission manager shows submissions for grading', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    $assignment = Assignment::factory()->create(['course_id' => $course->id]);
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    Submission::factory()->create(['assignment_id' => $assignment->id, 'user_id' => $mahasiswa->id]);

    Livewire::actingAs($dosen)
        ->test(\App\Livewire\SubmissionManager::class, [
            'courseId' => $course->id,
            'assignmentId' => $assignment->id,
        ]);
});

test('announcement shows published announcements', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Announcement::factory()->create([
        'title' => 'Pengumuman Penting',
        'author_id' => $admin->id,
        'published_at' => now(),
    ]);

    Livewire::actingAs($admin)
        ->test(\App\Livewire\Announcements::class)
        ->assertSee('Pengumuman Penting');
});

test('semester manager shows semesters for admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Semester::factory()->create(['name' => 'Ganjil 2025/2026']);

    Livewire::actingAs($admin)
        ->test(\App\Livewire\SemesterManager::class)
        ->assertSee('Ganjil 2025/2026');
});

test('user management shows users for admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    User::factory()->count(3)->create(['role' => 'mahasiswa']);

    Livewire::actingAs($admin)
        ->test(\App\Livewire\UserManagement::class)
        ->assertSee('User');
});
