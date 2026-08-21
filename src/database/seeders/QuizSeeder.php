<?php
// database/seeders/QuizSeeder.php
namespace Database\Seeders;

// 以下3行でモデルをインポート
use App\Models\Choice;
use App\Models\Question;
use App\Models\Quiz;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


// メモ：　　上の方にあるrun()はコメントアウトして、下の方に新しいrun()を追加しています。
//　　上のものはweek35で作成した固定クイズ用のコード、下のものはダミーデータ大量作成用のコードです。
class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    // public function run(): void
    // {
    //     //以下のコードをコーディング(問題作成)
    //     // 1) ITクイズ
    //     $itQuiz = Quiz::create(['name' => 'ITクイズ']);

    //     $q1 = Question::create([
    //         'quiz_id' => $itQuiz->id,
    //         'image' => null,
    //         'text' => '日本のIT人材が2030年には最大どれくらい不足すると言われているでしょうか？',
    //         'supplement' => null,
    //     ]);

    //     Choice::insert([
    //         ['question_id' => $q1->id, 'text' => '約79万人', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
    //         ['question_id' => $q1->id, 'text' => '約28万人', 'is_correct' => true,  'created_at' => now(), 'updated_at' => now()],
    //         ['question_id' => $q1->id, 'text' => '約183万人', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
    //     ]);

    //     $q2 = Question::create([
    //         'quiz_id' => $itQuiz->id,
    //         'image' => null,
    //         'text' => '既存業界のビジネスと、先進的なテクノロジーを結びつけて生まれた、新しいビジネスのことをなんと言うでしょう？',
    //         'supplement' => null,
    //     ]);

    //     Choice::insert([
    //         ['question_id' => $q2->id, 'text' => 'INTECH', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
    //         ['question_id' => $q2->id, 'text' => 'BIZTECH', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
    //         ['question_id' => $q2->id, 'text' => 'X-TECH', 'is_correct' => true,  'created_at' => now(), 'updated_at' => now()],
    //     ]);

    //     $q3 = Question::create([
    //         'quiz_id' => $itQuiz->id,
    //         'image' => null,
    //         'text' => 'IoTとは何の略でしょう？',
    //         'supplement' => null,
    //     ]);

    //     Choice::insert([
    //         ['question_id' => $q3->id, 'text' => 'Internet of Things', 'is_correct' => true,  'created_at' => now(), 'updated_at' => now()],
    //         ['question_id' => $q3->id, 'text' => 'Information on Tool', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
    //         ['question_id' => $q3->id, 'text' => 'Integrate into Technology', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
    //     ]);

    //     // 2) 別カテゴリ（例：自己紹介クイズ）
    //     $introQuiz = Quiz::create(['name' => '自己紹介クイズ']);

    //     $iq1 = Question::create([
    //         'quiz_id' => $introQuiz->id,
    //         'image' => null,
    //         'text' => '出身地はどこでしょう？',
    //         'supplement' => null,
    //     ]);

    //     Choice::insert([
    //         ['question_id' => $iq1->id, 'text' => '東京', 'is_correct' => true,  'created_at' => now(), 'updated_at' => now()],
    //         ['question_id' => $iq1->id, 'text' => 'ハワイ', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
    //         ['question_id' => $iq1->id, 'text' => 'ロンドン', 'is_correct' => false, 'created_at' => now(), 'updated_at' => now()],
    //     ]);
    // }
    public function run(): void
    {
        // 既存の固定クイズは残す方針（ITクイズ/紹介クイズがすでにある前提）
        // もし無ければここで作ってもOK

        // なので確実な実装に直す（上を消して、下だけ使ってOK）
        $quizzes = Quiz::factory()->count(100)->create()->each(function (Quiz $quiz) {
            // 1 quiz = 3 questions
            $questions = Question::factory()->count(3)->create([
                'quiz_id' => $quiz->id,
            ]);

            foreach ($questions as $question) {
                // 1 question = 3 choices
                $choices = Choice::factory()->count(3)->create([
                    'question_id' => $question->id,
                    'is_correct' => false,
                ]);

                // ランダムに1つだけ正解にする
                $choices->random()->update(['is_correct' => true]);
            }
        });
    }
}
