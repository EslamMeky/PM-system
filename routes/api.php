<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\ProjectController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});


Route::prefix('projects')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [ProjectController::class, 'index']);
    Route::get('/{id}', [ProjectController::class, 'show']);
    Route::post('/', [ProjectController::class, 'store'])->middleware('role:admin');
    Route::put('/{id}', [ProjectController::class, 'update'])->middleware('role:admin');
    Route::delete('/{id}', [ProjectController::class, 'destroy'])->middleware('role:admin');
});

Route::prefix('tasks')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/projects/{project_id}/tasks', [TaskController::class,'index']);
    Route::get('/{id}', [TaskController::class,'show']);
    Route::post('/projects/{project_id}/tasks', [TaskController::class,'store'])->middleware('role:manager');
    Route::put('/{id}', [TaskController::class,'update']);
    Route::delete('/{id}', [TaskController::class,'destroy'])->middleware('role:manager');

});


Route::prefix('comments')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/{task_id}', [CommentController::class,'index']);
    Route::post('/{task_id}', [CommentController::class,'store']);

});
