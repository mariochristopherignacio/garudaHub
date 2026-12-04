
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;

Route::get('/', [ProjectController::class, 'index'])->name('projects.index');

Route::get('/projects/create', [ProjectController::class, 'create'])
    ->middleware('auth')
    ->name('projects.create');

Route::get('/projects/{project}', [ProjectController::class, 'show'])
    ->name('projects.show');

Route::middleware('auth')->group(function () {
    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::post('/projects/{project}/bids', [BidController::class, 'store'])
        ->name('bids.store');

    Route::post('/bids/{bid}/pick', [BidController::class, 'pick'])
        ->name('bids.pick');
});
