<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('match_games', function (Blueprint $table) {
        $table->json('lineup')->nullable(); // خانة ذكية بتشيل بيانات كتير
        $table->json('statistics')->nullable(); // وكمان خانة للاحصائيات بالمرة
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            //
        });
    }
};
