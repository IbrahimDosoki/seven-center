<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Role-based dashboard redirect after login
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isTeacher()) {
        return redirect()->route('teacher.dashboard');
    }

    if ($user->isAssistant()) {
        return redirect()->route('assistant.dashboard');
    }

    if ($user->isStudent()) {
        return redirect()->route('student.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin dashboard
Route::middleware(['auth', 'verified', 'role:admin', 'can:view-admin-dashboard'])
    ->get('/admin/dashboard', function () {
        return view('dashboard');
    })
    ->name('admin.dashboard');

// Teacher dashboard
Route::middleware(['auth', 'verified', 'role:teacher', 'can:view-teacher-dashboard'])
    ->get('/teacher/dashboard', function () {
        return view('dashboard');
    })
    ->name('teacher.dashboard');

// Assistant dashboard
Route::middleware(['auth', 'verified', 'role:assistant', 'can:view-assistant-dashboard'])
    ->get('/assistant/dashboard', function () {
        return view('dashboard');
    })
    ->name('assistant.dashboard');

// Student dashboard
Route::middleware(['auth', 'verified', 'role:student', 'can:view-student-dashboard'])
    ->get('/student/dashboard', function () {
        return view('dashboard');
    })
    ->name('student.dashboard');

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('teacher', TeacherController::class);
    Route::resource('student', StudentController::class);
    Route::resource('assistant', AssistantController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
