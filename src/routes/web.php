<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// week34
Route::get('/website', [WebsiteController::class, 'index'])->name('website.index');
Route::get('/users', [UserController::class, 'index'])->name('users.index');

// week35-36
Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');

// week38
Route::get('/quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('quizzes.edit');
Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');

// week39
Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');

// week40
Route::get('/admin', function () {
    return view('admin.index');
})->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->name('admin.index');

// week41-42
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->group(function () {
        Route::get('/quizzes', [QuizController::class, 'adminIndex'])->name('admin.quizzes.index');
        Route::get('/quizzes/create', [QuizController::class, 'create'])->name('admin.quizzes.create');
        Route::post('/quizzes', [QuizController::class, 'store'])->name('admin.quizzes.store');
        Route::get('/quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('admin.quizzes.edit');
        Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('admin.quizzes.update');
        Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('admin.quizzes.destroy');
    });

// week47-48 管理者機能
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->group(function () {
        // week47: 管理者一覧
        Route::get('/admins', [AdminController::class, 'admins'])->name('admin.admins.index');
        // week48: ユーザー管理
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users.index');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    });

// week45-48 POSSE MEDIA
Route::middleware(['auth'])->prefix('posse-media')->group(function () {
    // 投稿一覧（トップページ）
    Route::get('/', [PostController::class, 'index'])->name('posse-media.index');

    // 投稿作成（week45）
    Route::get('/posts/create', [PostController::class, 'create'])->name('posse-media.posts.create');
    Route::post('/posts/draft', [PostController::class, 'saveDraft'])->name('posse-media.posts.draft');
    Route::post('/posts', [PostController::class, 'store'])->name('posse-media.posts.store');

    // 投稿詳細
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posse-media.posts.show');

    // 投稿編集
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posse-media.posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posse-media.posts.update');

    // 投稿削除
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posse-media.posts.destroy');

    // コメント
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('posse-media.comments.store');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('posse-media.comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('posse-media.comments.destroy');
});

require __DIR__.'/auth.php';
