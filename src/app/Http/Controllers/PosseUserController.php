<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PosseUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PosseUserController extends Controller
{
    // ログインフォーム表示
    public function showLoginForm()
    {
        return view('posse-media.login');
    }

    // ログイン処理
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = PosseUser::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);

            return redirect()->route('posse-media.index');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    // ログアウト処理
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
