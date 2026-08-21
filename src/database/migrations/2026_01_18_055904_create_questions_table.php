<?php
// quizzes テーブルのマイグレーションファイル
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
        // 以下5行をコーディング
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('カテゴリライズしたクイズ名 ex.) ITクイズ');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
