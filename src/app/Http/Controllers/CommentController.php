<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // コメント投稿
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'body'    => $request->input('body'),
        ]);

        return back()->with('success', 'コメントを投稿しました。');
    }

    // コメント更新
    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $comment->update(['body' => $request->input('body')]);

        return back()->with('success', 'コメントを更新しました。');
    }

    // コメント削除（論理削除）
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'コメントを削除しました。');
    }
}
