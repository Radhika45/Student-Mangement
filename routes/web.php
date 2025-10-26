<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\Auth\TeacherLoginController;
use App\Http\Controllers\TeacherMessageController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\TeacherProfileController;
/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/
Route::get('student/login', [StudentLoginController::class, 'showLoginForm'])->name('student.login');
Route::post('student/login', [StudentLoginController::class, 'login'])->name('student.login.submit');
Route::post('student/logout', [StudentLoginController::class, 'logout'])->name('student.logout');

Route::get('student/dashboard', function () {
    return view('student.dashboard');
})->middleware('auth:student');


/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
*/
Route::get('teacher/login', [TeacherLoginController::class, 'showLoginForm'])->name('teacher.login');
Route::post('teacher/login', [TeacherLoginController::class, 'login'])->name('teacher.login.submit');
Route::post('teacher/logout', [TeacherLoginController::class, 'logout'])->name('teacher.logout');

// Example teacher dashboard route (protected)
Route::get('teacher/dashboard', function () {
    return view('teacher.dashboard');
})->middleware('auth:teacher');


Route::post('/teacher/message/send', [TeacherMessageController::class, 'store'])
    ->name('teacher.message.send')
    ->middleware('auth:teacher');



Route::middleware('auth:student')->group(function () {
    Route::get('student/profile', [StudentProfileController::class, 'edit'])->name('student.profile.edit');
    Route::post('student/profile', [StudentProfileController::class, 'update'])->name('student.profile.update');

    Route::get('student/change-password', [StudentProfileController::class, 'showChangePasswordForm'])->name('student.password.form');
    Route::post('student/change-password', [StudentProfileController::class, 'changePassword'])->name('student.password.update');
});

Route::middleware('auth:teacher')->group(function () {
    Route::get('teacher/profile', [TeacherProfileController::class, 'edit'])->name('teacher.profile.edit');
    Route::post('teacher/profile', [TeacherProfileController::class, 'update'])->name('teacher.profile.update');

    Route::get('teacher/change-password', [TeacherProfileController::class, 'showChangePasswordForm'])->name('teacher.password.form');
    Route::post('teacher/change-password', [TeacherProfileController::class, 'changePassword'])->name('teacher.password.update');
});