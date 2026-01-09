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
    Schema::create('players', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // اسم اللاعب
        $table->string('position'); // مركزه (مهاجم، حارس..)
        $table->integer('shirt_number'); // رقم القميص
        $table->string('image')->nullable(); // صورته
        $table->string('team_name'); // بيلعب في فريق إيه (عشان نربطه)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
