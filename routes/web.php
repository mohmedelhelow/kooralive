<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TeamController;
use App\Models\Player;
use App\Http\Controllers\MatchController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/news/{slug}', [PostController::class, 'show'])->name('post.show');
Route::get('/team/{name}', [TeamController::class, 'show'])->name('team.show');
Route::get('/test-players', function () {
    return Player::take(10)->get();
});
Route::get('/match/{id}', [MatchController::class, 'show'])->name('match.show');
Route::get('/matches-list', function () {
    return view('matches_page'); // اسم ملف الـ blade اللي هنعمله الخطوة الجاية
});

Route::get('/news-list', function () { return view('news_page'); });

Route::get('/test-matches', function () {
    // 1. فحص التوكن
    $token = env('FOOTBALL_DATA_TOKEN');
    if (!$token) {
        return response()->json(['error' => '❌ التوكن غير موجود في ملف .env'], 500);
    }

    // 2. محاولة الاتصال المباشر ليوم 11 يناير
    $response = Http::withHeaders([
        'X-Auth-Token' => $token
    ])->get('https://api.football-data.org/v4/matches', [
        'dateFrom' => '2026-01-30', // تاريخ الغد
        'dateTo'   => '2026-01-30', // بعد بكرة
    ]);

    return [
        'status_code' => $response->status(), // حالة الاتصال (200 تعني نجاح، 403 ممنوع، 429 ضغط زائد)
        'token_used' => substr($token, 0, 5) . '...', // أول 5 حروف من التوكن للتأكد
        'data' => $response->json() // البيانات الخام القادمة من المصدر
    ];
});
