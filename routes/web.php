<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

Route::get('/', [ProjectController::class, 'index'])
    ->name('projects.index');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/projects/create', [ProjectController::class, 'create'])
    ->middleware('auth')
    ->name('projects.create');

Route::get('/projects/{project}', [ProjectController::class, 'show'])
    ->name('projects.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::post('/projects/{project}/bids', [BidController::class, 'store'])
        ->name('bids.store');

    Route::post('/bids/{bid}/pick', [BidController::class, 'pick'])
        ->name('bids.pick');

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::put('/admin/users/{user}/role', [AdminController::class, 'updateRole'])
        ->name('admin.users.role');

    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])
        ->name('admin.users.destroy');

    Route::delete('/admin/projects/{project}', [AdminController::class, 'destroyProject'])
        ->name('admin.projects.destroy');
});
