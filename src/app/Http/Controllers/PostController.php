<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // 投稿一覧
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('posse-media.posts.index', compact('posts'));
    }

    // 投稿詳細
    public function show(Post $post)
    {
        $post->load(['user', 'comments.user']);
        return view('posse-media.posts.show', compact('post'));
    }

    // 投稿作成フォーム表示（セッションの下書きを復元）
    public function create()
    {
        $draft = session('post_draft', []);
        return view('posse-media.posts.create', compact('draft'));
    }

    // 下書き保存（セッション）
    public function saveDraft(Request $request)
    {
        $request->session()->put('post_draft', [
            'title' => $request->input('title'),
            'body'  => $request->input('body'),
        ]);

        return back()->with('draft_saved', '下書きを保存しました。');
    }

    // 編集フォーム表示
    public function edit(Post $post)
    {
        return view('posse-media.posts.edit', compact('post'));
    }

    // 投稿を更新
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $post->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post->update([
            'title'      => $request->input('title'),
            'body'       => $request->input('body'),
            'image_path' => $imagePath,
        ]);

        return redirect()->route('posse-media.index')->with('success', '投稿を更新しました。');
    }

    // 投稿を削除（論理削除）
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posse-media.index')->with('success', '投稿を削除しました。');
    }

    // 投稿を保存
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'user_id'    => Auth::id(),
            'title'      => $request->input('title'),
            'body'       => $request->input('body'),
            'image_path' => $imagePath,
        ]);

        // 投稿後に下書きを削除
        $request->session()->forget('post_draft');

        return redirect()->route('posse-media.index')->with('success', '投稿しました。');
    }
}
