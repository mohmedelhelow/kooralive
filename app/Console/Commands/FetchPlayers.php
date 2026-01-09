<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\MatchGame;
use App\Models\Player;

class FetchPlayers extends Command
{
    protected $signature = 'fetch:players';
    protected $description = 'Fetch players for teams in our database';

    public function handle()
    {
        $this->info('Starting to fetch squads...');

        // 1. نجيب أرقام كل الفرق اللي عندنا في الداتابيز (بدون تكرار)
        $homeTeams = MatchGame::pluck('home_team_id', 'home_team')->toArray();
        $awayTeams = MatchGame::pluck('away_team_id', 'away_team')->toArray();

        // دمج المصفوفتين عشان يبقى معانا كل الفرق
        $allTeams = $homeTeams + $awayTeams;

        $count = 0;

        foreach ($allTeams as $teamName => $teamId) {
            if (!$teamId) continue;

            $this->info("Fetching players for: $teamName (ID: $teamId)");

            // 2. نكلم الـ API
            $response = Http::withHeaders([
                'X-Auth-Token' => env('FOOTBALL_DATA_TOKEN'),
            ])->get("https://api.football-data.org/v4/teams/$teamId");

            if ($response->failed()) {
                $this->error("Failed to fetch $teamName");
                continue;
            }

            $squad = $response->json()['squad'] ?? [];

            // 3. تخزين اللاعبين
            foreach ($squad as $playerData) {
                Player::updateOrCreate(
                    ['name' => $playerData['name'], 'team_name' => $teamName], // لو اللاعب موجود حدثه
                    [
                        'position'     => $playerData['position'] ?? 'N/A',
                        'shirt_number' => $playerData['shirtNumber'] ?? 0,
                        'team_name'    => $teamName,
                        // الـ API المجاني مش بيبعت صور اللعيبة للأسف، هنحط صورة افتراضية
                        'image'        => null
                    ]
                );
            }

            $count++;

            // ⚠️ هام جداً: لازم ننام 6 ثواني بين كل فريق والتاني
            // لأن الـ API المجاني بيسمح بـ 10 طلبات بس في الدقيقة
            // لو شيلنا السطر ده الموقع هيعملك بلوك
            $this->info("Waiting 6 seconds to avoid ban...");
            sleep(6);
        }

        $this->info("Done! Updated players for $count teams.");
    }
}
