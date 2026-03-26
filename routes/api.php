<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/match-test', [\App\Http\Controllers\Api\Matching\MatchController::class, 'test']);
Route::get('/ai-test', [\App\Http\Controllers\Api\Matching\MatchController::class, 'aiTest']);
use App\Http\Controllers\Api\Matching\MatchController;

Route::get('/ai-test', [MatchController::class, 'test']);
Route::post('/match', [MatchController::class, 'match']);
