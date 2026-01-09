<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نادي {{ $teamName }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a1a2e;
            --accent: #27ae60;
            --bg-light: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #2d3436;
            --text-muted: #636e72;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow-md: 0 8px 30px rgba(0,0,0,0.08);
            --radius: 16px;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg-light);
            margin: 0;
            color: var(--text-main);
            padding-bottom: 80px;
        }

        /* === الهيدر الاحترافي === */
        .team-header {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); /* تدرج فخم */
            color: white;
            text-align: center;
            padding: 60px 0 80px;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: -40px; /* لدمج المحتوى مع الهيدر */
            z-index: 1;
        }

        .back-btn {
            position: absolute;
            right: 30px;
            top: 30px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(5px);
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .back-btn:hover { background: var(--accent); transform: translateX(-5px); border-color: var(--accent); }

        .team-logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            background: white;
            padding: 15px;
            border-radius: 50%;
            box-shadow: 0 0 0 8px rgba(255,255,255,0.1);
            margin-bottom: 15px;
        }

        .team-header h1 { margin: 10px 0 5px; font-size: 36px; font-weight: 800; letter-spacing: -0.5px; }
        .team-header p { opacity: 0.8; font-size: 16px; margin: 0; font-weight: 400; }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        /* === العناوين === */
        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 50px 0 25px;
        }
        .section-title {
            font-size: 24px;
            color: var(--primary);
            font-weight: 800;
            margin: 0;
            position: relative;
        }
        .section-header::after {
            content: '';
            flex: 1;
            height: 2px;
            background: #e0e0e0;
            border-radius: 2px;
        }

        /* === بطاقات اللاعبين === */
        .pos-badge {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .players-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .player-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: var(--shadow-sm);
            border: 1px solid transparent;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .player-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--accent);
        }

        .player-icon {
            width: 45px; height: 45px;
            background: #eefbf3;
            color: var(--accent);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .player-info { display: flex; flex-direction: column; }
        .p-name { font-weight: 700; font-size: 15px; color: var(--text-main); }
        .p-num {
            color: var(--accent);
            font-weight: 800;
            font-size: 13px;
            background: rgba(39, 174, 96, 0.1);
            padding: 2px 8px;
            border-radius: 6px;
            margin-top: 5px;
            display: inline-block;
            width: fit-content;
        }

        /* === بطاقات المباريات === */
        .match-card {
            background: var(--card-bg);
            padding: 20px 25px;
            margin-bottom: 20px;
            border-radius: var(--radius);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .match-card:hover { box-shadow: var(--shadow-md); transform: scale(1.01); }

        /* تأثير جانبي جمالي للكارت */
        .match-card::before {
            content: ''; position: absolute; right: 0; top: 0; bottom: 0; width: 6px;
            background: var(--accent); border-radius: 0 4px 4px 0; opacity: 0; transition: 0.3s;
        }
        .match-card:hover::before { opacity: 1; }

        .team-box {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 700;
            font-size: 16px;
            color: var(--primary);
        }
        .home { justify-content: flex-end; text-align: left; }
        .away { justify-content: flex-start; text-align: right; }

        .small-logo { width: 40px; height: 40px; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1)); }

        .match-center {
            flex: 0 0 140px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .score-link {
            background: #f8f9fa;
            padding: 8px 20px;
            border-radius: 12px;
            font-size: 20px;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            transition: 0.3s;
            border: 1px solid #eee;
            margin-bottom: 5px;
            display: block;
            width: fit-content;
        }
        .score-link:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 10px rgba(26, 26, 46, 0.2);
        }

        .meta-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .live-badge {
            background: #e74c3c; color: white; padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: bold; animation: pulse 1.5s infinite;
        }

        .status-badge {
            background: #eee; color: #777; padding: 4px 12px; border-radius: 6px;
            font-size: 14px; font-weight: bold; text-decoration: none;
        }

        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.6; } 100% { opacity: 1; } }

        @media (max-width: 600px) {
            .team-header { padding: 40px 0 60px; }
            .team-logo { width: 90px; height: 90px; }
            h1 { font-size: 26px; }
            .team-box { flex-direction: column; gap: 5px; font-size: 13px; text-align: center !important; }
            .home, .away { justify-content: center; }
            .match-card { padding: 15px 10px; }
            .match-center { flex: 0 0 100px; }
            .score-link { font-size: 18px; padding: 5px 15px; }
        }
    </style>
</head>
<body>

    <div class="team-header">
        <a href="/" class="back-btn">الرئيسية ⌂</a>
        <img src="{{ $teamLogo }}" class="team-logo">
        <h1>{{ $teamName }}</h1>
        <p>الملف الرسمي للفريق</p>
    </div>

    <div class="container">

        <div class="section-header">
            <h2 class="section-title">قائمة اللاعبين</h2>
        </div>

        @if(isset($players) && $players->count() > 0)

            @php $goalkeepers = $players->where('position', 'Goalkeeper'); @endphp
            @if($goalkeepers->count() > 0)
                <div class="pos-badge">🧤 حراسة المرمى</div>
                <div class="players-grid">
                    @foreach($goalkeepers as $player)
                        <div class="player-card">
                            <div class="player-icon">GK</div>
                            <div class="player-info">
                                <span class="p-name">{{ $player->name }}</span>
                                @if($player->shirt_number > 0)
                                    <span class="p-num">{{ $player->shirt_number }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @php $defenders = $players->where('position', 'Defence'); @endphp
            @if($defenders->count() > 0)
                <div class="pos-badge">🛡️ خط الدفاع</div>
                <div class="players-grid">
                    @foreach($defenders as $player)
                        <div class="player-card">
                            <div class="player-icon">DF</div>
                            <div class="player-info">
                                <span class="p-name">{{ $player->name }}</span>
                                @if($player->shirt_number > 0)
                                    <span class="p-num">{{ $player->shirt_number }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @php $midfielders = $players->where('position', 'Midfield'); @endphp
            @if($midfielders->count() > 0)
                <div class="pos-badge">🎯 خط الوسط</div>
                <div class="players-grid">
                    @foreach($midfielders as $player)
                        <div class="player-card">
                            <div class="player-icon">MF</div>
                            <div class="player-info">
                                <span class="p-name">{{ $player->name }}</span>
                                @if($player->shirt_number > 0)
                                    <span class="p-num">{{ $player->shirt_number }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @php $attackers = $players->where('position', 'Offence'); @endphp
            @if($attackers->count() > 0)
                <div class="pos-badge">⚽ خط الهجوم</div>
                <div class="players-grid">
                    @foreach($attackers as $player)
                        <div class="player-card">
                            <div class="player-icon">FW</div>
                            <div class="player-info">
                                <span class="p-name">{{ $player->name }}</span>
                                @if($player->shirt_number > 0)
                                    <span class="p-num">{{ $player->shirt_number }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        @else
            <div style="text-align: center; padding: 40px; color: #999;">
                <p>جاري تحديث قائمة اللاعبين...</p>
            </div>
        @endif

        <div class="section-header">
            <h2 class="section-title">سجل المباريات</h2>
        </div>

        @foreach($matches as $match)
            <div class="match-card">
                <div class="team-box home">
                    <span>{{ $match->home_team }}</span>
                    <img src="{{ $match->home_logo }}" class="small-logo">
                </div>

                <div class="match-center">

                    @if($match->status == 'FT' || $match->status == 'IN_PLAY' || $match->status == '1H' || $match->status == '2H')
                        <a href="{{ route('match.show', $match->api_id) }}" class="score-link">
                            {{ $match->home_score }} - {{ $match->away_score }}
                        </a>

                        @if($match->status != 'FT')
                             <span class="live-badge">مباشر</span>
                        @else
                             <span class="meta-info">انتهت</span>
                        @endif

                    @else
                        <a href="{{ route('match.show', $match->api_id) }}" class="status-badge">
                            {{ $match->match_time->format('H:i') }}
                        </a>
                        <span class="meta-info" style="margin-top: 5px">لم تبدأ</span>
                    @endif

                    <div class="meta-info" style="margin-top: 5px;">
                        <span>{{ $match->match_time->format('Y-m-d') }}</span>
                        <span style="color: var(--accent);">{{ $match->league_name }}</span>
                    </div>
                </div>

                <div class="team-box away">
                    <img src="{{ $match->away_logo }}" class="small-logo">
                    <span>{{ $match->away_team }}</span>
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>
