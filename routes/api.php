<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\MatchGame;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MatchController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/matches', function () {
    return MatchGame::orderBy('match_time', 'asc')->get();
});

Route::get('/news', function () {
    // هات آخر 5 أخبار منشورة، الأجدد فالأقدم
    return Post::where('is_published', true)->latest()->take(5)->get();
});

Route::get('/posts', [PostController::class, 'index']);

Route::get('/matches', [MatchController::class, 'index']);
