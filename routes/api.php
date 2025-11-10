<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\TableController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;
Route::post('/login', [AuthController::class, 'login']);
Route::get('table', [TableController::class, 'index']);
Route::post('/table', [TableController::class, 'store']);
// Route::post('/table',function (Request $request) {
//     return $request;
// });

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
