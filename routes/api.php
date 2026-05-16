<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Імпортуємо всі наші контролери
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\SubtaskController; 



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/health', [HealthController::class, 'index']);

Route::post('/tasks', [TaskController::class, 'store']);

Route::post('/subtasks', [SubtaskController::class, 'store']);