<?php

use App\Models\User;
use App\Models\Course;
use App\Models\Module;
use App\Models\Material;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\ForumThread;
use App\Models\ForumReply;
use App\Models\Enrollment;
use App\Models\Semester;
use App\Models\Announcement;
use App\Models\Schedule;

test('user model has correct role checks', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $dosen = User::factory()->create(['role' => 'dosen']);
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

    expect($admin->isAdmin())->toBeTrue();
    expect($admin->isDosen())->toBeFalse();
    expect($admin->isMahasiswa())->toBeFalse();

    expect($dosen->isAdmin())->toBeFalse();
    expect($dosen->isDosen())->toBeTrue();
    expect($dosen->isMahasiswa())->toBeFalse();

    expect($mahasiswa->isAdmin())->toBeFalse();
    expect($mahasiswa->isDosen())->toBeFalse();
    expect($mahasiswa->isMahasiswa())->toBeTrue();
});

test('user can have courses taught relationship', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    Course::factory()->count(2)->create(['dosen_id' => $dosen->id]);

    expect($dosen->coursesTaught)->toHaveCount(2);
});

test('user can have enrollments relationship', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    Enrollment::factory()->create(['user_id' => $mahasiswa->id, 'course_id' => $course->id]);

    expect($mahasiswa->enrollments)->toHaveCount(1);
    expect($mahasiswa->enrolledCourses)->toHaveCount(1);
});

test('course model has correct relationships', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);

    Module::factory()->count(3)->create(['course_id' => $course->id]);
    Assignment::factory()->count(2)->create(['course_id' => $course->id]);
    Quiz::factory()->create(['course_id' => $course->id]);
    ForumThread::factory()->count(2)->create(['course_id' => $course->id, 'user_id' => $dosen->id]);

    expect($course->modules)->toHaveCount(3);
    expect($course->assignments)->toHaveCount(2);
    expect($course->quizzes)->toHaveCount(1);
    expect($course->forumThreads)->toHaveCount(2);
});

test('module has materials relationship', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    $module = Module::factory()->create(['course_id' => $course->id]);
    Material::factory()->count(3)->create(['module_id' => $module->id]);

    expect($module->materials)->toHaveCount(3);
});

test('quiz has questions and attempts relationships', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    $quiz = Quiz::factory()->create(['course_id' => $course->id]);
    Question::factory()->count(5)->create(['quiz_id' => $quiz->id]);

    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    QuizAttempt::factory()->create(['quiz_id' => $quiz->id, 'user_id' => $mahasiswa->id]);

    expect($quiz->questions)->toHaveCount(5);
    expect($quiz->attempts)->toHaveCount(1);
});

test('submission has correct relationships', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    $assignment = Assignment::factory()->create(['course_id' => $course->id]);
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    $submission = Submission::factory()->create(['assignment_id' => $assignment->id, 'user_id' => $mahasiswa->id]);

    expect($submission->assignment)->toBeInstanceOf(Assignment::class);
    expect($submission->user)->toBeInstanceOf(User::class);
});

test('semester scope active works correctly', function () {
    Semester::factory()->create(['is_active' => false]);
    Semester::factory()->create(['is_active' => true]);
    Semester::factory()->create(['is_active' => false]);

    expect(Semester::active()->count())->toBe(1);
});

test('semester activate deactivates others', function () {
    $s1 = Semester::factory()->create(['is_active' => true]);
    $s2 = Semester::factory()->create(['is_active' => false]);

    $s2->activate();

    expect($s1->fresh()->is_active)->toBeFalse();
    expect($s2->fresh()->is_active)->toBeTrue();
});

test('forum thread has replies relationship', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    $course = Course::factory()->create(['dosen_id' => $dosen->id]);
    $thread = ForumThread::factory()->create(['course_id' => $course->id, 'user_id' => $mahasiswa->id]);
    ForumReply::factory()->count(3)->create(['thread_id' => $thread->id, 'user_id' => $dosen->id]);

    expect($thread->replies)->toHaveCount(3);
});
