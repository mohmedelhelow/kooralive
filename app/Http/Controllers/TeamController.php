<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MatchGame;
use App\Models\Player; // 👈 ده اللي كان ناقص

class TeamController extends Controller
{
    public function show($teamName)
    {
        $decodedName = urldecode($teamName);

        // 1. هات المباريات
        $matches = MatchGame::where('home_team', $decodedName)
                            ->orWhere('away_team', $decodedName)
                            ->orderBy('match_time', 'desc')
                            ->get();

        if ($matches->isEmpty()) { abort(404); }

        // 2. محاولة ذكية لجلب بيانات الفريق (ID والشعار) من أول مباراة
        $firstMatch = $matches->first();
        $teamLogo = '';

        if ($firstMatch->home_team == $decodedName) {
            $teamLogo = $firstMatch->home_logo;
        } else {
            $teamLogo = $firstMatch->away_logo;
        }

        // 3. جلب اللاعبين بالاسم
        // (تأكد إنك عملت php artisan fetch:players قبل كدة)
        $players = Player::where('team_name', $decodedName)->get();

        // لو ملقاش، نجرب نبحث بجزء من الاسم (حل الطوارئ)
        if ($players->count() == 0) {
            $players = Player::where('team_name', 'LIKE', "%{$decodedName}%")->get();
        }

        return view('team.show', [
            'teamName' => $decodedName,
            'teamLogo' => $teamLogo,
            'matches'  => $matches,
            'players'  => $players
        ]);
    }
}
