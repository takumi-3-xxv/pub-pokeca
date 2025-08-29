<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use App\Lib\Common;

// ログイン認証コントローラ
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        Log::debug("AuthenticatedSessionController::create()");
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // セッション登録
        $request->session()->regenerate();
        $request->session()->put('email', $request->email);
//        Cookie::queue("email", $request->email, config('session.lifetime')); // 個人情報はcookieで保存
        if ($request->has("name"))
            $request->session()->put('name', $request->name);
        if ($request->has("nickname"))
            $request->session()->put('nickname', $request->nickname);
        if ($request->has('password'))
            $request->session()->put('phash', Common::HashForPHash($request->password));
            
        Log::debug("AuthenticatedSessionController::store() redirect to HOME");
        Log::debug("HOME: ".RouteServiceProvider::$HOME);
        return redirect()->intended(RouteServiceProvider::$HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect(route("login"));
    }
}
