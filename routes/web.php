<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\UserController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::get('/quizzes', [AdminController::class, 'quizzes'])->name('quizzes');
    Route::get('/assignments', [AdminController::class, 'assignments'])->name('assignments');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});

// Manager Routes
Route::prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');
    Route::get('/team', [ManagerController::class, 'team'])->name('team');
    Route::get('/progress', [ManagerController::class, 'progress'])->name('progress');
});

// User Routes
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses', [UserController::class, 'courses'])->name('courses');
    Route::get('/progress', [UserController::class, 'progress'])->name('progress');
});