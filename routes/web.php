<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Calendar;
use App\Livewire\CourseCreate;
use App\Livewire\CourseDetail;
use App\Livewire\CourseList;
use App\Livewire\Dashboard;
use App\Livewire\AssignmentList;
use App\Livewire\AssignmentDetail;
use App\Livewire\AssignmentCreate;
use App\Livewire\SubmissionManager;
use App\Livewire\QuizList;
use App\Livewire\QuizCreate;
use App\Livewire\QuizTake;
use App\Livewire\ForumThread;
use App\Livewire\ForumDiscussion;
use App\Livewire\UserManagement;
use App\Livewire\MaterialManager;
use App\Livewire\ModuleManager;
use App\Livewire\CourseProgress;
use App\Livewire\StudentGrades;
use App\Livewire\MyAssignments;
use App\Livewire\MyQuizzes;
use App\Livewire\Announcements;
use App\Livewire\ActivityLog;
use App\Livewire\BackupManager;
use App\Livewire\Settings;
use App\Livewire\Statistics;
use App\Livewire\HelpPage;
use App\Livewire\DosenSubmissions;
use App\Livewire\DosenStudentGrades;
use App\Livewire\DosenStudentProgress;
use App\Livewire\DosenAssignmentOverview;
use App\Livewire\DosenQuizOverview;
use App\Livewire\DosenMaterialOverview;
use App\Livewire\DosenForumOverview;
use App\Livewire\QuizReview;
use App\Livewire\QuizDetail;
use App\Livewire\QuizEdit;
use App\Livewire\SemesterManager;
use App\Livewire\AnnouncementsManage;
use App\Livewire\QuestionBankManager;
use App\Livewire\StudentSchedule;
use App\Livewire\DosenSchedule;
use App\Livewire\ScheduleManager;
use App\Livewire\NotificationInbox;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', Dashboard::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Calendar (all roles)
    Route::get('/calendar', Calendar::class)->name('calendar');

    // Courses (all roles)
    Route::get('/courses', CourseList::class)->name('courses.index');
    Route::get('/courses/{courseId}', CourseDetail::class)->name('courses.show');

    // Announcements (all roles)
    Route::get('/announcements', Announcements::class)->name('announcements');

    // Notification Inbox (all roles)
    Route::get('/notifications', NotificationInbox::class)->name('notifications.inbox');

    // Activity Log (all roles)
    Route::get('/activity-log', ActivityLog::class)->name('activity-log');

    // Help (all roles)
    Route::get('/help', HelpPage::class)->name('help');

    // Student Grades (all roles - shows own grades)
    Route::get('/my-grades', StudentGrades::class)->name('student.grades');

    // Quiz Review (all roles - component handles authorization)
    Route::get('/courses/{courseId}/quizzes/{quizId}/review', QuizReview::class)->name('quizzes.review');
});

// === ADMIN ONLY ===
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', UserManagement::class)->name('users.index');
    Route::get('/backup-manager', BackupManager::class)->name('backup-manager');
    Route::get('/settings', Settings::class)->name('settings');
    Route::get('/statistics', Statistics::class)->name('statistics');
    Route::get('/admin/semesters', SemesterManager::class)->name('admin.semesters');
    Route::get('/announcements/manage', AnnouncementsManage::class)->name('announcements.manage');
});

// === ADMIN & DOSEN ===
Route::middleware(['auth', 'role:admin,dosen'])->group(function () {
    // Course Management
    Route::get('/courses/create', CourseCreate::class)->name('courses.create');

    // Assignments (create/manage)
    Route::get('/courses/{courseId}/assignments', AssignmentList::class)->name('assignments.index');
    Route::get('/courses/{courseId}/assignments/create', AssignmentCreate::class)->name('assignments.create');
    Route::get('/courses/{courseId}/assignments/{assignmentId}', AssignmentDetail::class)->name('assignments.show');
    Route::get('/courses/{courseId}/assignments/{assignmentId}/submissions', SubmissionManager::class)->name('submissions.index');

    // Quizzes (create/manage)
    Route::get('/courses/{courseId}/quizzes', QuizList::class)->name('quizzes.index');
    Route::get('/courses/{courseId}/quizzes/create', QuizCreate::class)->name('quizzes.create');
    Route::get('/courses/{courseId}/quizzes/{quizId}/detail', QuizDetail::class)->name('quizzes.detail');
    Route::get('/courses/{courseId}/quizzes/{quizId}/edit', QuizEdit::class)->name('quizzes.edit');

    // Materials & Modules
    Route::get('/courses/{courseId}/materials', MaterialManager::class)->name('courses.materials');
    Route::get('/courses/{courseId}/modules', ModuleManager::class)->name('courses.modules');

    // Student Progress
    Route::get('/courses/{courseId}/progress', CourseProgress::class)->name('courses.progress');

    // Forum
    Route::get('/courses/{courseId}/forum', ForumThread::class)->name('forum.index');
    Route::get('/courses/{courseId}/forum/{threadId}', ForumDiscussion::class)->name('forum.show');

    // Schedule Management
    Route::get('/schedules/manage', ScheduleManager::class)->name('schedules.manage');
});

// === MAHASISWA ONLY ===
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/my-assignments', MyAssignments::class)->name('my-assignments');
    Route::get('/my-quizzes', MyQuizzes::class)->name('my-quizzes');
    Route::get('/my-schedule', StudentSchedule::class)->name('student.schedule');

    // Quiz Taking
    Route::get('/courses/{courseId}/quizzes/{quizId}/take', QuizTake::class)->name('quizzes.take');
});

// === DOSEN ONLY ===
Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/dosen/submissions', DosenSubmissions::class)->name('dosen.submissions');
    Route::get('/dosen/student-grades', DosenStudentGrades::class)->name('dosen.student-grades');
    Route::get('/dosen/student-progress', DosenStudentProgress::class)->name('dosen.student-progress');
    Route::get('/dosen/assignments', DosenAssignmentOverview::class)->name('dosen.assignments');
    Route::get('/dosen/quizzes', DosenQuizOverview::class)->name('dosen.quizzes');
    Route::get('/dosen/materials', DosenMaterialOverview::class)->name('dosen.materials');
    Route::get('/dosen/forum', DosenForumOverview::class)->name('dosen.forum');
    Route::get('/dosen/question-bank', QuestionBankManager::class)->name('dosen.question-bank');
    Route::get('/dosen/schedule', DosenSchedule::class)->name('dosen.schedule');
});

require __DIR__.'/auth.php';
