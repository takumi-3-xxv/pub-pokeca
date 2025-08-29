<?php

namespace App\Http\Requests\Auth;

use App\Lib\Common;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

// RateLimiterを使って不正アクセス対策（ログイン用）
class LoginRequest extends FormRequest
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
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        Log::debug("authenticate()");
        $this->ensureIsNotRateLimited();

        $auth_email = Common::GetEmail($this->email);

        // deleted_atを反映し、ログインできなくする
        $user = User::where('email', $auth_email)->first();

        Log::debug("attempt()");
//        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
//    if (! Auth::attempt(["email" => $auth_email, "password" => $this->password], $this->boolean('remember'))) {
        if (($user && ($user->deleted_at !== null)) ||
            (! Auth::attempt(["email" => $auth_email, "password" => $this->password], false))) {

            // ログイン失敗時の処理
            $this->process_at_auth_fail($auth_email);

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }
        else
        {
            // ログイン成功時の処理
            $this->process_at_auth_success($auth_email);
        }
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        // 特定メアドが攻撃される対策、同一IPから不特定メアドが攻撃される対策
        $rate_limit = config("auth.passwords.users.ratelimit.login", 3);    // 回/分
        if ((! RateLimiter::tooManyAttempts($this->throttleKey_email(), $rate_limit)) && (! RateLimiter::tooManyAttempts($this->throttleKey_ip(), $rate_limit))) {
            // 正常終了
            return;
        }

        // 複数回ログインエラー

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey_email());
        $seconds = Max($seconds, RateLimiter::availableIn($this->throttleKey_ip()));

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * ログイン認証成功時の処理
     *
     */
    private function process_at_auth_success($auth_email)
    {
        Log::debug("process_at_auth_success()");
    
        // 成功日時をUserに保存
        $user = User::whereNull('deleted_at')->where("email", $auth_email)->first();
        if ($user)
        {
            $user->fail_count = 0;
            $user->succeeded_at = Carbon::now();
            $user->update();
        }

        RateLimiter::clear($this->throttleKey_email());
}
    
    /**
     * ログイン認証失敗時の処理
     *
     */
    private function process_at_auth_fail($auth_email)
    {
        Log::debug("process_auth_fail()");

        RateLimiter::hit($this->throttleKey_email());
        RateLimiter::hit($this->throttleKey_ip());

        // 失敗日時をUserに保存
        $user = User::whereNull('deleted_at')->where("email", $auth_email);
        if ($user->exists())
        {
            $user = $user->first();
            $user->fail_count++;
            $user->failed_at = Carbon::now();
            $user->update();
        }
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey_email(): string
    {
        return Str::transliterate(Str::lower($this->input('email')));
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey_ip(): string
    {
        return Str::transliterate($this->ip());
    }
}
