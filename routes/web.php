<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\TeacherScheduleController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;

// When someone hits "/", send them to the dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    // Dashboard with stats
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user && $user->isStudent()) {
            return redirect()->route('student.dashboard');
        }

        return view('dashboard', [
            'studentsCount'    => Student::count(),
            'coursesCount'     => Course::count(),
            'enrollmentsCount' => Enrollment::count(),
        ]);
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin-only area
    Route::middleware(['admin'])->group(function () {
        Route::resource('students', StudentController::class)->except(['create', 'store']);
        Route::resource('courses', CourseController::class);
        Route::resource('enrollments', EnrollmentController::class);

        Route::resource('admin/teachers', AdminTeacherController::class)
            ->parameters(['teachers' => 'teacher'])
            ->names('admin.teachers')
            ->except(['create', 'store']);

        Route::resource('admin/schedules', AdminScheduleController::class)
            ->parameters(['schedules' => 'schedule'])
            ->names('admin.schedules');

        Route::get('admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::put('admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

        // Extra route: show all courses for a given student
        Route::get('students/{student}/courses', [StudentController::class, 'courses'])
            ->name('students.courses');
    });

    // Teacher-only area
    Route::middleware(['teacher'])->group(function () {
        Route::get('/teacher/schedule', [TeacherScheduleController::class, 'index'])
            ->name('teacher.schedule');
    });

    // Student-only area
    Route::middleware(['student'])->group(function () {
        Route::get('/student/dashboard', [StudentPortalController::class, 'dashboard'])
            ->name('student.dashboard');
        Route::get('/student/courses', [StudentPortalController::class, 'courses'])
            ->name('student.courses');
        Route::post('/student/enrollments', [StudentPortalController::class, 'enroll'])
            ->name('student.enrollments.store');
    });
});
