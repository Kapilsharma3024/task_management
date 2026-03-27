<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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


Route::post('/register',[AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login',[AuthController::class, 'login'])->middleware('throttle:5,1');
Route::middleware(['auth:api','throttle:60,1'])->group( function (){
    Route::post('/logout',[AuthController::class, 'logout']);
    Route::prefix('tasks')->group( function (){
        Route::get('/', [TaskController::class, 'index']);
        Route::post('/', [TaskController::class, 'create']);
        Route::get('/{id}', [TaskController::class, 'view']);
        Route::put('/{id}', [TaskController::class, 'update']);
        Route::delete('/{id}', [TaskController::class, 'delete']);
    });
});

