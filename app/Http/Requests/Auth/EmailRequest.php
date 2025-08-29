<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

/**
 * RateLimiterを使って不正アクセス対策（ワンタイムパスワード用）
 */
class EmailRequest extends FormRequest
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
            'email' => ['required', 'string', 'email'],
        ];
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited($key)
    {
        RateLimiter::hit($this->throttleKey_email($key));
        RateLimiter::hit($this->throttleKey_ip($key));

        // 特定メアドが攻撃される対策、同一IPから不特定メアドが攻撃される対策
        $rate_limit = config("auth.passwords.users.ratelimit.otpwd", 5);    // 回/分
        if ((! RateLimiter::tooManyAttempts($this->throttleKey_email($key), $rate_limit)) && (! RateLimiter::tooManyAttempts($this->throttleKey_ip($key), $rate_limit))) {
            return true;
        }

        return false;
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey_email($key): string
    {
        return Str::transliterate($key . "_" . Str::lower($this->input('email')));
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey_ip($key): string
    {
        return Str::transliterate($key . "_" . $this->ip());
    }
}
