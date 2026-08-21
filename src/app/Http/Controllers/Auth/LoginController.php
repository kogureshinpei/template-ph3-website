<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 試行してログイン
        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            // ログインに成功したらダッシュボードにリダイレクト
            return redirect()->intended(route('dashboard'));
        }

        // ログイン失敗時
        return back()->withErrors([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Logout the user from the application.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // セッションをクリアしてからリダイレクト
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    protected function authenticated(Request $request, $user)
    {
        return redirect('/posse-media'); // ログイン後、POSSE MEDIAのホームページへリダイレクト
    }
}