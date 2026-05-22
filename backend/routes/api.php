<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/esemenyek', [EventController::class, 'allEvents']);
Route::put('/esemeny/{id}', [EventController::class, 'update']);
Route::delete('/esemenyek/{id}', [EventController::class, 'destroy']);
Route::get('/kategoriak', [CategoryController::class, 'index']);


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
