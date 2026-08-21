<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Http\Requests\AdminQuizStoreRequest;
use App\Models\Question;  // week43 

class QuizController extends Controller
{
    // クイズ一覧を表示
    // public function index()
    // {
    //     // ITクイズを表示（固定要件）
    //     $quiz = Quiz::where('name', 'ITクイズ')
    //         ->with(['questions.choices'])
    //         ->firstOrFail();

    //     return view('quizzes.index', compact('quiz'));
    // }
    // /quizzes : クイズ一覧
    public function index()
    {
        $quizzes = Quiz::query()->orderBy('id')->get();

        return view('quizzes.index', compact('quizzes'));
    }

    // /quizzes/{id} : 指定クイズの表示
    public function show(Quiz $quiz)
    {
        // 質問と選択肢をまとめて取る（N+1回避）
        // quizzes -> questions -> choices をまとめて取得（Eager Loading）
        // \DB::enableQueryLog();   // Eager Loadingができているかの確認 

        $quiz->load(['questions.choices']); // Eager Loading

        // \Log::info(\DB::getQueryLog()); // Eager Loadingができているかの確認

        return view('quizzes.show', compact('quiz'));
    }

    // week38 編集画面表示
    public function edit(Quiz $quiz)
    {
        return view('quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
{
    // ===== 共通バリデーション（week38） =====
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    $quiz->update([
        'name' => $request->name,
    ]);

    // ===== ここから分岐 =====
    if ($request->route()->getName() === 'admin.quizzes.update') {
        // week41 / week42（管理画面）
        return redirect()
            ->route('admin.quizzes.index')
            ->with('message', '（管理者）クイズを更新しました');
    }

    // week38（一般側）
    return redirect()
        ->route('quizzes.index')
        ->with('message', '更新されました！');
}

    // week39 クイズ削除
    public function destroy(Request $request, Quiz $quiz)
{
    // week39：SoftDelete
    $quiz->delete();

    if ($request->route()->getName() === 'admin.quizzes.destroy') {
        // 管理画面
        return redirect()
            ->route('admin.quizzes.index')
            ->with('status', '（管理者）削除しました');
    }

    // 一般側
    return redirect()
        ->route('quizzes.index')
        ->with('status', '削除しました！');
}

    // week42 管理者用：新規作成フォーム
    public function create()
    {
        // return view('admin.quizzes.create');
        // クイズのタイトル一覧を取得
        $quizzes = Quiz::all();

        // ビューに渡す
        return view('admin.quizzes.create', compact('quizzes'));
    }

    // week42 管理者用：新規作成保存　
    // public function store(AdminQuizStoreRequest $request)
    // {
    //     Quiz::create([
    //         'name' => $request->validated()['name'],
    //     ]);

    //     return redirect()
    //         ->route('admin.quizzes.index')
    //         ->with('message', '新しいクイズのタイトルを作成しました！');
    // }

    // week41 管理者用クイズ一覧
    public function adminIndex()
    {
        $quizzes = Quiz::withTrashed()->orderBy('id', 'desc')->paginate(20);

        return view('admin.quizzes.index', compact('quizzes'));
    }

    // week43 選択肢作成
    public function store(Request $request)
    {
        // バリデーション
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'question_text' => 'required|string|max:200',
            'choice_1' => 'required|string|max:100',
            'choice_2' => 'required|string|max:100',
            'choice_3' => 'required|string|max:100',
            'correct_choice' => 'required|in:1,2,3',
        ]);

        // クイズに関連する設問の作成
        $question = Question::create([
            'quiz_id' => $request->quiz_id,
            'text' => $request->question_text,
        ]);

        // 選択肢を作成
        $choices = [
            ['text' => $request->choice_1, 'is_correct' => $request->correct_choice == 1],
            ['text' => $request->choice_2, 'is_correct' => $request->correct_choice == 2],
            ['text' => $request->choice_3, 'is_correct' => $request->correct_choice == 3],
        ];

        foreach ($choices as $choice) {
            $question->choices()->create($choice);
        }

        return redirect()->route('admin.quizzes.index')->with('message', 'クイズが作成されました');
    }

}
