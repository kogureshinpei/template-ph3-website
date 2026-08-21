<?php
// week39の物理的なDelete処理のためのマイグレーションファイル

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // questions.quiz_id -> quizzes.id に cascade
        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign('questions_quiz_id_foreign');
            $table->foreign('quiz_id')
                ->references('id')->on('quizzes')
                ->onDelete('cascade');
        });

        // choices.question_id -> questions.id に cascade
        Schema::table('choices', function (Blueprint $table) {
            $table->dropForeign('choices_question_id_foreign');
            $table->foreign('question_id')
                ->references('id')->on('questions')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // rollback 時は cascade なしに戻す（必要なら）
        Schema::table('choices', function (Blueprint $table) {
            $table->dropForeign('choices_question_id_foreign');
            $table->foreign('question_id')
                ->references('id')->on('questions');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign('questions_quiz_id_foreign');
            $table->foreign('quiz_id')
                ->references('id')->on('quizzes');
        });
    }
};