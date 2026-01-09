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
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // عنوان الخبر
        $table->string('slug')->unique(); // رابط الخبر
        $table->text('content'); // تفاصيل الخبر
        $table->string('image')->nullable(); // صورة الخبر
        $table->boolean('is_published')->default(true); // نشر أم مسودة
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
