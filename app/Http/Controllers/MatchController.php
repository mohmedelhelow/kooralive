<?php

namespace App\Http\Controllers;

use App\Models\MatchGame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log; // 👈 هذا كان غالباً ناقصاً

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date', date('Y-m-d'));

        // 1. البحث في الداتابيز
        $matches = MatchGame::whereDate('match_time', $date)->get();

        // 2. إذا لم نجد مباريات، نجلبها من المصدر
        if ($matches->isEmpty()) {

            // نجلب البيانات ونخزنها
            try {
                $count = $this->fetchAndStoreMatchesForDate($date);
                if ($count > 0) {
                    $matches = MatchGame::whereDate('match_time', $date)->get();
                }
            } catch (\Exception $e) {
                // في حالة حدوث خطأ كارثي، نعرض رسالة الخطأ بدلاً من 500
                return response()->json([
                    'error' => true,
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ], 500);
            }
        }

        return response()->json($matches);
    }

    private function fetchAndStoreMatchesForDate($date)
    {
        // التحقق من التوكن
        if (!env('FOOTBALL_DATA_TOKEN')) {
            throw new \Exception("التوكن غير موجود في ملف .env");
        }

        $response = Http::withHeaders([
            'X-Auth-Token' => env('FOOTBALL_DATA_TOKEN'),
        ])->get("https://api.football-data.org/v4/matches", [
            'dateFrom' => $date,
            'dateTo'   => $date,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $matchesData = $data['matches'] ?? [];

            foreach ($matchesData as $matchData) {

                // استخدام data_get لتجنب الأخطاء إذا كانت القيم غير موجودة (null)
                // هذا يمنع الخطأ الشهير: Trying to access array offset on value of type null
                $homeScore = data_get($matchData, 'score.fullTime.home', 0);
                $awayScore = data_get($matchData, 'score.fullTime.away', 0);

                MatchGame::updateOrCreate(
                    ['api_id' => $matchData['id']],
                    [
                        'home_team'   => $matchData['homeTeam']['name'],
                        'home_logo'   => $matchData['homeTeam']['crest'],
                        'away_team'   => $matchData['awayTeam']['name'],
                        'away_logo'   => $matchData['awayTeam']['crest'],
                        'match_time'  => Carbon::parse($matchData['utcDate'])->setTimezone('Africa/Cairo'),
                        'status'      => $matchData['status'],
                        'league_name' => $matchData['competition']['name'],
                        'home_score'  => $homeScore, // استخدام القيم الآمنة
                        'away_score'  => $awayScore,
                    ]
                );
            }
            return count($matchesData);
        }

        // إذا فشل الاتصال، ارمي خطأ لنعرف السبب
        throw new \Exception("فشل الاتصال بالمصدر: " . $response->status() . " " . $response->body());
    }

    public function show($id)
    {
        $match = MatchGame::where('api_id', $id)->firstOrFail();
        // ... باقي الكود كما هو
        return view('match.show', compact('match'));
    }
}
