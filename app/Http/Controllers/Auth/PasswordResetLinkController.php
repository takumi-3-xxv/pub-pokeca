<?php

namespace App\Http\Controllers\Auth;

use App\Lib\Common;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\OneTimePasswordRequest;
use App\Http\Requests\Auth\EmailRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

// パスワードリセットリンク送信→パスワードリセット用ワンタイムパスワード送信に変更
class PasswordResetLinkController extends Controller
{
    const INVALID_USER = 'passwords.user';
    const INVALID_TOKEN = 'passwords.token';
    const RESET_THROTTLED = 'passwords.throttled';


    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store_otpwd(OneTimePasswordRequest $request)
    {
        // DB登録するデータ$auth_***を作成
        $auth_email = Common::GetEmail($request->email);

        // ワンタイムパスワードメール送信
        $request->sendOneTimePassword("RegUserStoreOtpwd", $auth_email, "reset_password");

        return view('auth.register-step2', ["process_type" => "reset_password", "post_url" => route("register.store"), "from_url" => route("password.request"), "return_url" => route("top"), "request" => $request]);
    }

    
    public function store_otpwd_get(OneTimePasswordRequest $request)
    {
        return view('auth.register-step2', ["process_type" => "reset_password", "post_url" => route("register.store"), "from_url" => route("password.request"), "return_url" => route("top"), "request" => $request]);
    }

    /**
     * 【削除予定】Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store_old(EmailRequest $request): RedirectResponse
    {
        if ($request->ensureIsNotRateLimited("PasswordResetStore"))
        {

            // We will send the password reset link to this user. Once we have attempted
            // to send the link, we will examine the response then see the message we
            // need to show to the user. Finally, we'll send out a proper response.
            Common::$email_org = $request->email;
            $status = Password::sendResetLink(
    //            $request->only('email')
                ["email" => Common::GetEmail($request->email)]
            );
        }
        else
            $status = Password::RESET_THROTTLED;

        // 成功しても失敗しても、$statusにメッセージが入って、前の画面に遷移
        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
}
