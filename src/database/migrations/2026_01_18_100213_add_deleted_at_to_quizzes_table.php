<?php
// quizzes テーブルに deleted_at カラムを追加するマイグレーションファイル(week39 ソフトデリート用)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->softDeletes(); // deleted_at 追加
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropSoftDeletes(); // deleted_at 削除
        });
    }
};
