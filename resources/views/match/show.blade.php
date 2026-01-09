<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $match->home_team }} vs {{ $match->away_team }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f0f2f5; margin: 0; padding-bottom: 50px; }

        /* شريط النتيجة */
        .score-board {
            background: linear-gradient(to bottom, #1a1a2e, #16213e);
            color: white;
            padding: 40px 20px;
            display: flex; justify-content: center; align-items: center; gap: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .team { text-align: center; width: 150px; }
        .team img { width: 80px; height: 80px; object-fit: contain; background: white; padding: 5px; border-radius: 50%; }
        .result { font-size: 48px; font-weight: bold; background: #27ae60; padding: 5px 30px; border-radius: 10px; }
        .meta { color: #aaa; font-size: 14px; margin-top: 10px; }

        /* التشكيلة */
        .lineup-container {
            max-width: 1000px; margin: 30px auto; display: flex; gap: 20px; padding: 0 20px;
        }
        .team-col { flex: 1; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .col-header {
            text-align: center; font-weight: bold; font-size: 18px; margin-bottom: 20px;
            padding-bottom: 10px; border-bottom: 2px solid #eee;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }

        .player-row {
            display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #f9f9f9;
        }
        .p-num {
            background: #333; color: white; width: 25px; height: 25px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold;
        }
        .p-pos { font-size: 12px; color: #777; width: 25px; }
        .p-name { font-weight: bold; font-size: 15px; }

        /* دكة البدلاء */
        .bench-title { margin-top: 30px; font-size: 14px; color: #777; background: #eee; padding: 5px 10px; border-radius: 5px; display: inline-block; }
    </style>
</head>
<body>

    <div class="score-board">
        <div class="team">
            <img src="{{ $match->home_logo }}">
            <h3>{{ $match->home_team }}</h3>
        </div>

        <div class="center-info" style="text-align: center">
            <div class="result">{{ $match->home_score }} - {{ $match->away_score }}</div>
            <div class="meta">{{ $match->match_time->format('H:i') }} | {{ $match->league_name }}</div>
            <div style="margin-top: 10px; font-size: 14px; color: #2ecc71;">{{ $match->status }}</div>
        </div>

        <div class="team">
            <img src="{{ $match->away_logo }}">
            <h3>{{ $match->away_team }}</h3>
        </div>
    </div>

    @if(!empty($match->lineup) && isset($match->lineup['home']) && count($match->lineup['home']) > 0)
    <div class="lineup-container">

        <div class="team-col">
            <div class="col-header">
                <img src="{{ $match->home_logo }}" width="30"> تشكيل {{ $match->home_team }}
            </div>

            @foreach($match->lineup['home'] as $player)
                <div class="player-row">
                    <span class="p-num">{{ $player['shirtNumber'] ?? '-' }}</span>
                    <span class="p-pos">{{ $player['position'] ?? '' }}</span>
                    <span class="p-name">{{ $player['name'] }}</span>
                </div>
            @endforeach

            <div class="bench-title">💺 دكة البدلاء</div>
            @foreach($match->lineup['bench_home'] as $player)
                <div class="player-row" style="opacity: 0.7;">
                    <span class="p-num" style="background: #777">{{ $player['shirtNumber'] ?? '-' }}</span>
                    <span class="p-name">{{ $player['name'] }}</span>
                </div>
            @endforeach
        </div>

        <div class="team-col">
            <div class="col-header">
                <img src="{{ $match->away_logo }}" width="30"> تشكيل {{ $match->away_team }}
            </div>

            @foreach($match->lineup['away'] as $player)
                <div class="player-row">
                    <span class="p-num">{{ $player['shirtNumber'] ?? '-' }}</span>
                    <span class="p-pos">{{ $player['position'] ?? '' }}</span>
                    <span class="p-name">{{ $player['name'] }}</span>
                </div>
            @endforeach

            <div class="bench-title">💺 دكة البدلاء</div>
            @foreach($match->lineup['bench_away'] as $player)
                <div class="player-row" style="opacity: 0.7;">
                    <span class="p-num" style="background: #777">{{ $player['shirtNumber'] ?? '-' }}</span>
                    <span class="p-name">{{ $player['name'] }}</span>
                </div>
            @endforeach
        </div>

    </div>
    @else
        <div style="text-align: center; margin-top: 50px; padding: 40px; background: white; border-radius: 10px; max-width: 600px; margin-left: auto; margin-right: auto; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <div style="font-size: 50px; margin-bottom: 20px;">🏟️</div>
            <h2 style="color: #333;">التشكيلة غير متوفرة حالياً</h2>
            <p style="color: #777; font-size: 16px; line-height: 1.6;">
                قد تكون المباراة لم تبدأ بعد، أو أن البيانات غير متاحة في الوقت الحالي.<br>
                عادةً تظهر التشكيلات قبل المباراة بـ 30 دقيقة.
            </p>
            <a href="/" style="display: inline-block; margin-top: 20px; color: white; background: #27ae60; padding: 10px 25px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                ⬅ العودة للرئيسية
            </a>
        </div>
    @endif

</body>
</html>
