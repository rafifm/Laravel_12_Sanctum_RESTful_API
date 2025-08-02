<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\MenuController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/greeting', function () {
    return 'Hello World';
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('roles', RoleController::class)->middleware(['checkrole:role,Master']);
    Route::apiResource('menus', MenuController::class)->middleware(['checkrole:role,Master']);

    Route::post('/roles/{role}/menus', [RoleController::class, 'assignMenus'])->middleware(['checkrole:role,Master']);
});