<?php
// week40 管理者ミドルウェア AdminMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     return $next($request);
    // }
    public function handle(Request $request, Closure $next)
    {
        // 未ログイン or 管理者でない → websiteへ
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect('/website');
        }

        return $next($request);
    }
}
