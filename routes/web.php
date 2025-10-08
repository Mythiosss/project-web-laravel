<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;

Route::get('/home', [HomeController::class, 'index']);
Route::get('/profil', [ProfileController::class, 'index']);
Route::get('/kontak', [KontakController::class, 'index']);
Route::get('/student', [StudentController::class, 'index']);
Route::get('/guardian', [GuardianController::class, 'index']);

