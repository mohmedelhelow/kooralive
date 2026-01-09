<div class="player-card">
    <div class="player-icon">
        @if($player->position == 'Goalkeeper') 🧤
        @elseif($player->position == 'Defence') 🛡️
        @elseif($player->position == 'Midfield') 🎯
        @else ⚽
        @endif
    </div>
    <div class="player-info">
        <span class="p-name">{{ $player->name }}</span>
        <div class="p-details">
            <span class="p-num">#{{ $player->shirt_number }}</span>
        </div>
    </div>
</div>
