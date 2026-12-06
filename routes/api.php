<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ExternalApiController;

Route::apiResource('projects', ProjectController::class);
Route::apiResource('tasks', TaskController::class);
Route::apiResource('tasks.comments', CommentController::class)->shallow();
Route::prefix('external')->group(function () {
    Route::get('/tasks', [ExternalApiController::class, 'index']);
    Route::get('/tasks/{id}', [ExternalApiController::class, 'show']);
    Route::post('/tasks', [ExternalApiController::class, 'store']);
});