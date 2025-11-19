<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\admin\AdminStudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\AdminGuardianController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\AdminClassroomController;
use App\Http\Controllers\TeacherController; 
use App\Http\Controllers\AdminTeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AdminSubjectController;

Route::get('/profile', [ProfilController::class, 'index'])->name('profile');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/guardian', [GuardianController::class, 'index'])->name('guardian');
Route::get('/classroom', [ClassroomController::class, 'index'])->name('classroom');
Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
Route::get('/subject', [SubjectController::class, 'index'])->name('subject');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::resource('students', AdminStudentController::class);
    Route::resource('subjects', AdminSubjectController::class);
    Route::resource('classrooms', AdminClassroomController::class);
    Route::resource('guardians', AdminGuardianController::class);
    Route::resource('teachers', AdminTeacherController::class);
});
