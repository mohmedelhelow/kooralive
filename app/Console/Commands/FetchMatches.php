<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\MatchGame;
use Carbon\Carbon;

class FetchMatches extends Command
{
    protected $signature = 'fetch:matches {days=3}';
    protected $description = 'جلب المباريات وتخزينها (يتم التقسيم تلقائياً لتجاوز حد الـ 10 أيام)';

    public function handle()
    {
        $daysInput = (int) $this->argument('days');

        // البداية: من يومين فاتوا
        $startDate = Carbon::today()->subDays(2);
        // النهاية: بعد عدد الأيام المطلوب
        $endDate = Carbon::today()->addDays($daysInput);

        $this->info("🚀 بدء عملية الجلب من {$startDate->format('Y-m-d')} إلى {$endDate->format('Y-m-d')}");

        // حلقة تكرارية لتقسيم المدة إلى فترات (كل فترة 10 أيام)
        $currentStart = $startDate->copy();

        while ($currentStart->lt($endDate)) {
            // تحديد نهاية الفترة الحالية (إما بعد 9 أيام أو عند تاريخ النهاية الكلي)
            $currentEnd = $currentStart->copy()->addDays(9);
            if ($currentEnd->gt($endDate)) {
                $currentEnd = $endDate;
            }

            $strFrom = $currentStart->format('Y-m-d');
            $strTo   = $currentEnd->format('Y-m-d');

            $this->line("⏳ جاري جلب الفترة: من $strFrom إلى $strTo ...");

            // استدعاء دالة الجلب للفترة الصغيرة
            $this->fetchRange($strFrom, $strTo);

            // الانتقال للفترة التالية (اليوم التالي لنهاية الفترة الحالية)
            $currentStart = $currentEnd->addDay();

            // انتظار ثانية واحدة لتجنب الحظر (Rate Limit)
            sleep(1);
        }

        $this->info("🎉 تمت العملية بالكامل!");
    }

    // دالة فرعية تقوم بالجلب والتخزين
    private function fetchRange($from, $to)
    {
        try {
            $response = Http::withHeaders([
                'X-Auth-Token' => env('FOOTBALL_DATA_TOKEN'),
            ])->get('https://api.football-data.org/v4/matches', [
                'dateFrom' => $from,
                'dateTo'   => $to,
            ]);

            if ($response->failed()) {
                $this->error("❌ خطأ في الفترة ($from - $to): " . $response->json()['message'] ?? $response->status());
                return;
            }

            $matches = $response->json()['matches'] ?? [];
            $count = count($matches);

            foreach ($matches as $match) {
                $homeScore = data_get($match, 'score.fullTime.home', 0);
                $awayScore = data_get($match, 'score.fullTime.away', 0);

                MatchGame::updateOrCreate(
                    ['api_id' => $match['id']],
                    [
                        'home_team'    => $match['homeTeam']['name'],
                        'home_team_id' => $match['homeTeam']['id'],
                        'home_logo'    => $match['homeTeam']['crest'],
                        'home_score'   => $homeScore,
                        'away_team'    => $match['awayTeam']['name'],
                        'away_team_id' => $match['awayTeam']['id'],
                        'away_logo'    => $match['awayTeam']['crest'],
                        'away_score'   => $awayScore,
                        'match_time'   => Carbon::parse($match['utcDate'])->setTimezone('Africa/Cairo'),
                        'status'       => $match['status'],
                        'league_name'  => $match['competition']['name'],
                    ]
                );
            }
            $this->info("✅ تم تحديث/إضافة $count مباراة.");

        } catch (\Exception $e) {
            $this->error("⚠️ حدث استثناء: " . $e->getMessage());
        }
    }
}
