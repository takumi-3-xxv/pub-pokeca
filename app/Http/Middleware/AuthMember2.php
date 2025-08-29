<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthMember2
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 会員アカウントでないならエラー
        if ($request->user() && (!$request->user()->member2) && (!$request->user()->manager))
            return abort(403, "閲覧権限がありません");

        // 会員資格を途中で失った場合、ログアウト
        if ($request->user() && ($request->user()->deleted_at !== null))
            return redirect(route('logout'));

        return $next($request);
    }
}
