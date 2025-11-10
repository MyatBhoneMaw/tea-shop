<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\TableController;
use Illuminate\Support\Facades\Route;


Route::post('/login', [AuthController::class, 'login']);


Route::get('table', [TableController::class, 'index']);
Route::post('/table', [TableController::class, 'store']);
Route::post('/table/delete/{id}', [TableController::class, 'delete']);
