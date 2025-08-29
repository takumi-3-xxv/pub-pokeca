<?php

namespace App\Http\Requests\Auth;

use App\Lib\Common;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Otpwd;
use App\Http\Requests\Auth\EmailRequest;
use App\Mail\OneTimePasswordMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Log;

// ワンタイムパスワード認証と、RateLimiterによる試行回数制限の組み合わせ
class OneTimePasswordRequest extends EmailRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }

    /**
     * それぞれの$process_typeごとの、E-mailによるUserテーブル検索時の検索レコード数（-1で対象外）
     */
    private function GetCountFromType($process_type): int
    {
        if ($process_type == "regist_user")
            return 0;
        if ($process_type == "reset_password")
            return 1;
        if ($process_type == "change_profile")
            return 0;
        if ($process_type == "change_profile_wo_email")
            return 1;
        if ($process_type == "guest_login")
            return 0;
        if ($process_type == "send_mail")
            return -1;

        // ここは通らない
        dd($process_type);
        return -1;
    }

    public function sendOneTimePassword($key, $auth_email, $process_type = "regist_user"): bool
    {
        Log::debug("sendOneTimePassword() " . $process_type);
        $request = $this;
        if ($request->ensureIsNotRateLimited($key))
        {
            Log::debug("2");
            $secret_mail = (config("auth.passwords.users.secret_mail", "true") == "true");

            // メール重複確認（ハッシュ化対応）
            $count_check = $this->GetCountFromType($process_type);
            $count = $count_check;
            if ($count_check >=0)
                $count = User::whereNull('deleted_at')->where('email', '=', $auth_email)->where('guest', '=', 0)->count();
            if( ($count == $count_check) || ($secret_mail && (($process_type == "regist_user") || ($process_type == "guest_login"))) )
            {
                Log::debug("3");
                // ワンタイムパスワードを生成、モデル格納、メール送信
                $len = config('auth.passwords.' . config('auth.defaults.passwords') . '.otpwd.length');
                $otpwd_str = sprintf("%0".$len."d", rand(0, pow(10, (int)$len) - 1));

                // 古いデータを削除
                Otpwd::where("email", $auth_email)->delete();

                // ワンタイムパスワードDBに登録
                $otpwds = Otpwd::create([
                    'email' => $auth_email,
                    'password' => $otpwd_str,
                    'count' => 0
                ]);

                // ワンタイムパスワード認証メール送信
                Mail::to($request->email)->send(new OneTimePasswordMail($otpwd_str));
                Log::debug("4");
            }
            else
            if ( !$secret_mail )
            {
                // ここでエラーを出すと、メアドが登録されているかどうかが分かってしまう
                if (($process_type == "regist_user") || ($process_type == "guest_login"))
                {
                    // メールがDBに既に存在
                    // 前の画面に遷移
                    throw ValidationException::withMessages([
                        'email' => __("This email address is already registered.")
                    ]);
                    return false;
                }
                else
                {
                    throw ValidationException::withMessages([
                        'email' => __('passwords.user'),
                    ]);
                    return false;
                }
            }
            else
            {
                Log::debug("7 secret error");
            }
        }
        else    // if ($request->ensureIsNotRateLimited())
        {
            // 試行回数制限
            // 前の画面に遷移
            Log::debug("7 error");
            throw ValidationException::withMessages([
                'email' => __(Password::RESET_THROTTLED)
            ]);
            return false;
        }

        return true;
    }

    public function IsOneTimePasswordPassed(OneTimePasswordRequest $request, $key, $auth_email): bool
    {
        Log::debug("IsOneTimePasswordPassed()");
        $request = $this;
        if ($request->ensureIsNotRateLimited("RegUserStore"))
        {
            Log::debug("2 $auth_email");
            // ワンタイムパスワード認証
            $otpwd = Otpwd::where("email", $auth_email);
            if ($otpwd->exists())
            {
                Log::debug("3");
                if ($otpwd->first()->password == $request->otpwd)
                {
                    // 一致していたらエントリーを削除
                    $otpwd->delete();
                    Log::debug("4");
                }
                else
                {
                    // 3回で失敗
                    $maxcount =  config( 'auth.passwords.' . config('auth.defaults.passwords') . '.otpwd.maxcount' );
                    Otpwd::where("email", $auth_email)->first()->increment("count");
                    $otpwd = Otpwd::where([["email", $auth_email], ['count', '>=',  $maxcount]]); 

                    if ($otpwd->exists())
                    {
                        $error_str = __("password is invalid due to too many errors.");
                        $otpwd->delete();
                    }
                    else
                        $error_str = __("invalid one-time password.");
                        Log::debug("5 err");

                    // ワンタイムパスワード認証エラー、前の画面に戻る
                    throw ValidationException::withMessages([
                        'otpwd' => $error_str,
                    ]);
                    return false;
                }
            }
            else
            {
                Log::debug("one-time password is not found.");
                $error_str = __("one-time password is expired. try again.");

                // ワンタイムパスワード認証エラー、前の画面に戻る
                throw ValidationException::withMessages([
                    'otpwd' => $error_str,
                ]);
                return false;
            }
        }
        else    // if ($request->ensureIsNotRateLimited())
        {
            $status = Password::RESET_THROTTLED; // 規定回数に達したため再試行はしばらく出来ません。
            throw ValidationException::withMessages([
                'email' => trans($status),
            ]);
            return false;
        }
        Log::debug("5");
        return true;
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited($key): bool
    {
        if (EmailRequest::ensureIsNotRateLimited($key))
        {
            // 期限切れのエントリーを削除
            $expired =  config( 'auth.passwords.' . config('auth.defaults.passwords') . '.otpwd.expire' );
            Otpwd::where('created_at', '<',  date('Y-m-d H:i:s', time()-($expired*60)))->delete();

            $request = $this;
            $request->validate(     ['email'    => ['string', 'email', 'max:255']]);    // 'unique:'.User::class は除外（forget-passwordがあるので）
            if ($request->has("name"))
                $request->validate( ['name'     => ['required', 'string', 'max:50']]);
            if ($request->has("nickname"))
                $request->validate( ['nickname' => ['required', 'string', 'max:20']]);
            if ($request->has("user_name"))
                $request->validate( ['user_name'=> ['required', 'string', 'max:20']]);
            if ($request->has("password"))
                $request->validate( ['password' => ['required', 'confirmed', Rules\Password::defaults()]]);

            return true;
        }

        return false;
    }
}
