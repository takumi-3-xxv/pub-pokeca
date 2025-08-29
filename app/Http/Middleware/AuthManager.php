<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $edit=null): Response
    {
        // マネージャーアカウントでないならHOMEへリダイレクト
        if ($request->user() && (!$request->user()->manager))
            return abort(403, "閲覧権限がありません");

        if ($edit && !$request->user()->$edit)
            return abort(403, "閲覧権限がありません");

        return $next($request);
    }
}
