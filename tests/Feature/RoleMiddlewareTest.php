<?php

use App\Models\User;

test('unauthenticated user is redirected to login', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect('/login');
});

test('admin can access admin-only pages', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/users')->assertOk();
    $this->actingAs($admin)->get('/statistics')->assertOk();
    $this->actingAs($admin)->get('/admin/semesters')->assertOk();
    $this->actingAs($admin)->get('/backup-manager')->assertOk();
    $this->actingAs($admin)->get('/settings')->assertOk();
});

test('dosen cannot access admin-only pages', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);

    $this->actingAs($dosen)->get('/users')->assertForbidden();
    $this->actingAs($dosen)->get('/statistics')->assertForbidden();
    $this->actingAs($dosen)->get('/admin/semesters')->assertForbidden();
    $this->actingAs($dosen)->get('/backup-manager')->assertForbidden();
    $this->actingAs($dosen)->get('/settings')->assertForbidden();
});

test('mahasiswa cannot access admin-only pages', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

    $this->actingAs($mahasiswa)->get('/users')->assertForbidden();
    $this->actingAs($mahasiswa)->get('/statistics')->assertForbidden();
    $this->actingAs($mahasiswa)->get('/admin/semesters')->assertForbidden();
    $this->actingAs($mahasiswa)->get('/backup-manager')->assertForbidden();
    $this->actingAs($mahasiswa)->get('/settings')->assertForbidden();
});

test('dosen can access dosen-only pages', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);

    $this->actingAs($dosen)->get('/dosen/submissions')->assertOk();
    $this->actingAs($dosen)->get('/dosen/student-grades')->assertOk();
    $this->actingAs($dosen)->get('/dosen/student-progress')->assertOk();
    $this->actingAs($dosen)->get('/dosen/question-bank')->assertOk();
    $this->actingAs($dosen)->get('/dosen/schedule')->assertOk();
});

test('mahasiswa cannot access dosen-only pages', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

    $this->actingAs($mahasiswa)->get('/dosen/submissions')->assertForbidden();
    $this->actingAs($mahasiswa)->get('/dosen/student-grades')->assertForbidden();
    $this->actingAs($mahasiswa)->get('/dosen/question-bank')->assertForbidden();
});

test('admin cannot access dosen-only pages', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/dosen/submissions')->assertForbidden();
    $this->actingAs($admin)->get('/dosen/question-bank')->assertForbidden();
});

test('mahasiswa can access mahasiswa-only pages', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

    $this->actingAs($mahasiswa)->get('/my-assignments')->assertOk();
    $this->actingAs($mahasiswa)->get('/my-quizzes')->assertOk();
    $this->actingAs($mahasiswa)->get('/my-schedule')->assertOk();
});

test('dosen cannot access mahasiswa-only pages', function () {
    $dosen = User::factory()->create(['role' => 'dosen']);

    $this->actingAs($dosen)->get('/my-assignments')->assertForbidden();
    $this->actingAs($dosen)->get('/my-quizzes')->assertForbidden();
    $this->actingAs($dosen)->get('/my-schedule')->assertForbidden();
});

test('all authenticated users can access shared pages', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $dosen = User::factory()->create(['role' => 'dosen']);
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

    foreach ([$admin, $dosen, $mahasiswa] as $user) {
        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/calendar')->assertOk();
        $this->actingAs($user)->get('/courses')->assertOk();
        $this->actingAs($user)->get('/announcements')->assertOk();
        $this->actingAs($user)->get('/notifications')->assertOk();
        $this->actingAs($user)->get('/activity-log')->assertOk();
        $this->actingAs($user)->get('/help')->assertOk();
        $this->actingAs($user)->get('/my-grades')->assertOk();
    }
});
