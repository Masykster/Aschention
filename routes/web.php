<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\CustomFieldController;
use App\Http\Controllers\PipelineController;
use App\Http\Controllers\PipelineStageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('app.dashboard') : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->prefix('app')->name('app.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('contacts', ContactController::class);
    Route::resource('companies', CompanyController::class);
    
    Route::resource('deals', DealController::class);
    Route::patch('deals/{deal}/stage', [DealController::class, 'updateStage'])->name('deals.stage.update');
    
    Route::resource('activities', ActivityController::class);
    Route::patch('activities/{activity}/complete', [ActivityController::class, 'complete'])->name('activities.complete');

    // Settings routes — admin + super_admin only
    Route::middleware('permission:settings.access')->group(function () {
        Route::resource('pipelines', PipelineController::class);
        Route::post('pipeline-stages', [PipelineStageController::class, 'store'])->name('pipeline-stages.store');
        Route::patch('pipeline-stages/{pipelineStage}/reorder', [PipelineStageController::class, 'reorder'])->name('pipeline-stages.reorder');
        Route::delete('pipeline-stages/{pipelineStage}', [PipelineStageController::class, 'destroy'])->name('pipeline-stages.destroy');
        Route::resource('tags', TagController::class);
        Route::resource('teams', TeamController::class);
        Route::resource('custom-fields', CustomFieldController::class);
    });

    // Board view accessible to all authenticated users
    Route::get('pipelines/{pipeline}/board', [PipelineController::class, 'board'])->name('pipelines.board');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
