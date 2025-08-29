<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
use App\Models\Member;

class AuthMember
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 会員アカウントでないならエラー
        if ($request->user() && (!$request->user()->member))
            return abort(403, "閲覧権限がありません");

        // 会員資格を途中で失った場合、ログアウト
        if ($request->user() && ($request->user()->deleted_at !== null))
            return redirect(route('logout'));

        $expired_at = null;
        $member = null;
        if ($request->user()->member_id)
        {
            $member = Member::whereNull('deleted_at')->Find($request->user()->member_id);
            if ($member)
                $expired_at = $member->expired_at;
        }
        // 有効期限切れ
        if (($expired_at != null) && ($expired_at <= Carbon::now()))
        {
            $request->user()->deleted_at = Carbon::now();
            $request->user()->update();
            if ($member)
            {
                $member->deleted_at = Carbon::now();
                $member->update();
            }
            return redirect(route('logout'));
        }
    
        return $next($request);
    }
}
