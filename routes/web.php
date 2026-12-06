<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::post('/tasks/reorder', [TaskController::class, 'reorder'])
    ->name('tasks.reorder');
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('tasks', TaskController::class)->only(['store', 'update', 'destroy']);

Route::resource('projects', ProjectController::class)->only(['store']);
