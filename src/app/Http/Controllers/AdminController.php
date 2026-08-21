<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // 管理者ログインページ表示
    public function loginForm()
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.index');
        }
        return view('admin.login');
    }

    // 管理者ログイン処理
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->is_admin) {
                $request->session()->regenerate();
                return redirect()->route('admin.index');
            }
            Auth::logout();
            return back()->withErrors(['email' => '管理者アカウントではありません。']);
        }

        return back()->withErrors(['email' => 'メールアドレスまたはパスワードが正しくありません。']);
    }

    // 管理者一覧
    public function admins()
    {
        $admins = User::where('is_admin', true)->latest()->get();
        return view('admin.admins.index', compact('admins'));
    }

    // ユーザー一覧
    public function users()
    {
        $users = User::where('is_admin', false)->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // ユーザー削除（論理削除）
    public function destroyUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'ユーザーを削除しました。');
    }
}
