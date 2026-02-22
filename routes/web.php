<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectTypeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'index'])->name('projects.index');

Route::prefix('project-types')->group(function () {
    Route::get('/', [ProjectTypeController::class, 'index'])->name('project-types.index');
    Route::get('/create', [ProjectTypeController::class, 'create'])->name('project-types.create');
    Route::post('/store', [ProjectTypeController::class, 'store'])->name('project-types.store');
    Route::get('/{id}/edit', [ProjectTypeController::class, 'edit'])->name('project-types.edit');
    Route::put('/{id}/update', [ProjectTypeController::class, 'update'])->name('project-types.update');
    Route::delete('/{id}/delete', [ProjectTypeController::class, 'destroy'])->name('project-types.delete');
});

Route::prefix('projects')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/store', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/{id}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/{id}/update', [ProjectController::class, 'update'])->name('projects.update');
    Route::get('/{id}', [ProjectController::class, 'show'])->name('projects.show');
    Route::delete('/{id}/delete', [ProjectController::class, 'destroy'])->name('projects.delete');
    Route::get('/{projectId}/tasks', [TaskController::class, 'listByProject']);
});

Route::prefix('tasks')->group(function () {
    Route::post('/store', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/{id}/update', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/{id}/delete', [TaskController::class, 'destroy'])->name('tasks.delete');
    Route::put('/{id}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');
});
