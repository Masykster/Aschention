<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\Settings\TeamController;
use App\Http\Controllers\Settings\UserController;
use App\Http\Controllers\Settings\CustomFieldController;
use App\Http\Controllers\PipelineController;
use App\Http\Controllers\Settings\PipelineSettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('app.dashboard') : redirect()->route('login');
});

// Breeze auth controllers redirect to route('dashboard') — alias it
Route::middleware(['auth', 'verified'])->get('/dashboard', fn () => redirect()->route('app.dashboard'))->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('app')->name('app.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/contacts/import', [App\Http\Controllers\ImportController::class, 'contacts'])->name('contacts.import');
    Route::get('/contacts/export', [App\Http\Controllers\ExportController::class, 'contacts'])->name('contacts.export');
    Route::resource('contacts', ContactController::class);
    
    Route::resource('companies', CompanyController::class);
    
    Route::get('/deals/board', [DealController::class, 'board'])->name('deals.board');
    Route::patch('/deals/{deal}/stage', [DealController::class, 'updateStage'])->name('deals.stage.update');
    Route::resource('deals', DealController::class);
    
    Route::patch('/activities/{activity}/complete', [ActivityController::class, 'complete'])->name('activities.complete');
    Route::resource('activities', ActivityController::class);
    
    Route::resource('notes', NoteController::class);
    
    Route::resource('tasks', TaskController::class);
    
    Route::resource('tags', TagController::class)->only(['index', 'store', 'destroy']);
    
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'index'])->name('search');

    Route::post('/notifications/read', function (\Illuminate\Http\Request $request) {
        $request->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.read');

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/profile', [App\Http\Controllers\Settings\ProfileController::class, 'edit'])->name('profile');
        Route::patch('/profile', [App\Http\Controllers\Settings\ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/password', [App\Http\Controllers\Settings\ProfileController::class, 'updatePassword'])->name('password');

        Route::get('/team', [TeamController::class, 'index'])->name('team');
        Route::post('/team/invite', [TeamController::class, 'invite'])->name('team.invite');
        Route::delete('/team/{user}', [TeamController::class, 'remove'])->name('team.remove');
        Route::patch('/team/{user}/role', [TeamController::class, 'changeRole'])->name('team.role');

        // Admin only users manage
        Route::middleware('permission:users.manage')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
        });

        Route::middleware('permission:settings.access')->group(function () {
            Route::get('/pipelines', [PipelineSettingsController::class, 'index'])->name('pipelines');
            Route::post('/pipelines', [PipelineSettingsController::class, 'store'])->name('pipelines.store');
            Route::patch('/pipelines/{pipeline}', [PipelineSettingsController::class, 'update'])->name('pipelines.update');
            Route::delete('/pipelines/{pipeline}', [PipelineSettingsController::class, 'destroy'])->name('pipelines.destroy');
            Route::post('/pipelines/{pipeline}/stages', [PipelineSettingsController::class, 'addStage'])->name('pipelines.stages.store');
            Route::delete('/pipelines/stages/{stage}', [PipelineSettingsController::class, 'deleteStage'])->name('pipelines.stages.destroy');
            Route::patch('/pipelines/stages/{stage}/reorder', [PipelineSettingsController::class, 'reorderStage'])->name('pipelines.stages.reorder');

            Route::get('/custom-fields', [CustomFieldController::class, 'index'])->name('custom-fields');
            Route::post('/custom-fields', [CustomFieldController::class, 'store'])->name('custom-fields.store');
            Route::patch('/custom-fields/{field}', [CustomFieldController::class, 'update'])->name('custom-fields.update');
            Route::delete('/custom-fields/{field}', [CustomFieldController::class, 'destroy'])->name('custom-fields.destroy');
        });
    });
});

require __DIR__.'/auth.php';
