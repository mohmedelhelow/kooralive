<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchGame extends Model
{
    use HasFactory;

    protected $guarded = []; // السماح بتعبئة جميع الحقول

    // تحويل الوقت ليتم التعامل معه كتاريخ وليس نص
    protected $casts = [
        'match_time' => 'datetime',
        'lineup' => 'array',      // 👈 حولها لمصفوفة أوتوماتيك
    'statistics' => 'array',
    ];
    protected $fillable = [
    'api_id',
    'home_team', 'home_team_id', 'home_logo', 'home_score', // زودنا home_team_id
    'away_team', 'away_team_id', 'away_logo', 'away_score', // زودنا away_team_id
    'match_time', 'status', 'league_name','lineup',     // 👈👈 لازم تكون مكتوبة هنا
    'statistics'
];
}
