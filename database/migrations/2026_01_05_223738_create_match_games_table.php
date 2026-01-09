<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('match_games', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('api_id')->unique(); // رقم المباراة عند المزود (لمنع التكرار)

        // الفريق الأول (صاحب الأرض)
        $table->string('home_team');
        $table->string('home_logo')->nullable();
        $table->integer('home_score')->nullable(); // النتيجة قد تكون فارغة قبل المباراة

        // الفريق الثاني (الضيف)
        $table->string('away_team');
        $table->string('away_logo')->nullable();
        $table->integer('away_score')->nullable();

        // تفاصيل المباراة
        $table->dateTime('match_time'); // موعد المباراة
        $table->string('status'); // حالة المباراة (جارية، انتهت، لم تبدأ)
        $table->string('league_name'); // اسم الدوري

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_games');
    }
};
