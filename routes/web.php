<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AlertController;

// Auth Routes
Route::get('/',      [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Students
    Route::get('/students',            [StudentController::class, 'index'])->name('students.index');
    Route::post('/students',           [StudentController::class, 'store'])->name('students.store');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

    // Supervisors
    Route::get('/supervisors',                [SupervisorController::class, 'index'])->name('supervisors.index');
    Route::post('/supervisors',               [SupervisorController::class, 'store'])->name('supervisors.store');
    Route::post('/supervisors/assign',        [SupervisorController::class, 'assign'])->name('supervisors.assign');
    Route::delete('/supervisors/{supervisor}', [SupervisorController::class, 'destroy'])->name('supervisors.destroy');

    // Projects
    Route::get('/projects',           [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects',          [ProjectController::class, 'store'])->name('projects.store');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // Alerts
    Route::get('/alerts',         [AlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts',        [AlertController::class, 'store'])->name('alerts.store');
    Route::delete('/alerts/{alert}', [AlertController::class, 'destroy'])->name('alerts.destroy');
});
