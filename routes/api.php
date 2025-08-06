
<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Todo\TodolistController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout']);

    // User Management
    Route::prefix('user')->group(function () {
        Route::get('/', [AuthController::class, 'show']);
        Route::put('/', [AuthController::class, 'update']);
    });

    // Todolist and Social features
    Route::prefix('todolists')->group(function () {
        Route::get('/', [TodolistController::class, 'index']);
        Route::post('/', [TodolistController::class, 'store']);
        Route::get('/{uuid}/show', [TodolistController::class, 'show']);
        Route::put('/{uuid}/update', [TodolistController::class, 'update']);
        Route::delete('/{uuid}/delete', [TodolistController::class, 'destroy']);
        Route::post('/{uuid}/items', [TodolistController::class, 'addItem']);
        Route::post('/{uuid}/invite_user', [TodolistController::class, 'inviteUser']);
    });

    // user search
    Route::get('/users', [TodolistController::class, 'allUsers']);
});