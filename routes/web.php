<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', [UserController::class, 'index']);

Route::post('/', [UserController::class, 'store']);

Route::get('/editar/{id}', [UserController::class, 'edit']);

Route::put('/editar/{id}', [UserController::class, 'update']);

Route::delete('/delete/{id}', [UserController::class, 'destroy']);