<?php

namespace App\Http\Controllers\Auth;

use App\Lib\Common;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SubscriptionController;
use App\Http\Requests\Auth\OneTimePasswordRequest;
use App\Models\User;
use App\Models\Member;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\AddressChangedMail;
use App\Mail\PasswordChangedMail;
use App\Mail\AccountCreatedMail;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        if (!env('ENABLE_NEW_MANAGER'))
            abort(403, "ENABLE_NEW_MANAGER=0");

        return view('auth.register-step1', ['request' => $request])->with('guest', 0);
    }

    /**
     * Display the registration view.
     */
    public function store_otpwd(OneTimePasswordRequest $request)//: View
    {
        // DB登録するデータ$auth_***を作成
        $auth_email = Common::GetEmail($request->email);

        if ($request->has('regist_key'))
        {
            // メアド未登録でレジストキー一致なら、メアドを登録する
            $member = Member::whereNull('deleted_at')->where('regist_key', $request->regist_key)->whereNull('email')->first();
            if (!$member)
            {
                throw ValidationException::withMessages([
                    'email' => 'このページからのユーザー登録はできません',
                ]);
            }
        }
        else if ($request->has('subscription_id') && $request->has('subscription_pwd'))
        {
            $is_allowed = false;
            $member = Member::whereNull('deleted_at')->where('subscription_id', $request->subscription_id)->first();
            if ($member)
                if (Hash::check($request->subscription_pwd.SubscriptionController::$salt, $member->subscription_pwd))
                    $is_allowed = true;

            if (!$is_allowed)
            {
                throw ValidationException::withMessages([
                    'subscription_pwd' => '新規登録専用IDまたはパスワードが正しくありません',
                ]);
            }
        }
        else
        {
            // ユーザーアカウントが存在する場合は、メンバーにメアドがなければ、エラー
            if (User::count())
            {
                if (Member::whereNull('deleted_at')->where('email', $auth_email)->count() == 0)
                {
                    throw ValidationException::withMessages([
                        'email' => 'ユーザー登録可能なメールアドレスではありません',
                    ]);

                }
            }
        }

        // ワンタイムパスワードメール送信
        $request->sendOneTimePassword("RegUserStoreOtpwd", $auth_email, "regist_user");

        return view('auth.register-step2', ["process_type" => "regist_user", "post_url" => route("register.store"), "from_url" => route("register"), "return_url" => route("top"), "request" => $request]);
    }

    /**
     * Display the registration view.
     * store()でValidationエラーで戻ってきたとき
     */

    public function store_otpwd_get(Request  $request): View
    {
        return view('auth.register-step2', ["process_type" => "regist_user", "post_url" => route("register.store"), "from_url" => route("register"), "return_url" => route("top"), "request" => $request]);
    }


    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
//    public function store(Request $request): RedirectResponse
    public function store(OneTimePasswordRequest $request)
    {
        Log::debug("0 store");
        // DB登録するデータ$auth_***を作成
        $auth_email = Common::GetEmail($request->email);
        Log::debug("4 " . $request->process_type);

        // ワンタイムパスワード認証
        if ($request->IsOneTimePasswordPassed($request, "RegUserStoreOtpwd", $auth_email))
        {
            Log::debug("IsOneTimePasswordPassed() " . $request->process_type);

            // 新規ユーザー登録
            if ($request->process_type == "regist_user")
            {
                // name設定
                if (config("ユーザーニックネーム有効", 0))
                    $auth_nickname = $request->nickname;
                else
                    $auth_nickname = "";
                if (config("ユーザー氏名有効", 0))
                    $auth_name = $request->name;
                else
                    $auth_name = $auth_nickname;

                // Userをメアドで検索（削除マークなし）
                $user = User::whereNull('deleted_at')->where('email', '=', $auth_email)->first();

                if ($user)
                {
                    // 既にユーザーが存在
                    if ($user->guest == 0)
                    {
                        throw ValidationException::withMessages([
                            'email' => __("This email address is already registered.")
                        ]);
                    }
                    else
                    {
                        // ゲストユーザーを通常ユーザーに変更
                        $user->name = $auth_name;
                        $user->nickname = $auth_nickname;
                        $user->guest = 0;
                        $user->password = Hash::make($request->password);
                        $user->update();
                    }
                }
                else
                {
                    if (config('新規アカウント停止'))
                        abort(403);

                    // ユーザをDBに登録
                    $user = User::create([
                        'name' => $auth_name,
                        'nickname' => $auth_nickname,
                        'email' => $auth_email,
                        'password' => Hash::make($request->password),
                        'email_verified_at' => Carbon::now(),
                    ]);
                    $user->affiliate_id = Common::GetAffiliateId($user->id);
                    $user->update();

                    // レジストキーがあればメアド登録
                    if ($request->has('regist_key'))
                    {
                        // メアド未登録でレジストキー一致なら、メアドを登録する
                        $member = Member::whereNull('deleted_at')->where('regist_key', $request->regist_key)->whereNull('email')->first();
                        if ($member)
                        {
                            $member->email = $auth_email;
                            $member->user_id = $user->id;
                            $member->update();
                            $user->member_id = $member->id;
                            $user->update();
                        }
                        else
                        {
                            $user->delete();
                            throw ValidationException::withMessages([
                                'email' => 'このページからのユーザー登録はできません',
                            ]);
                        }
                    }
                    else if ($request->has('subscription_id') && $request->has('subscription_pwd'))
                    {
                        $is_allowed = false;
                        $member = Member::whereNull('deleted_at')->where('subscription_id', $request->subscription_id)->first();
                        if ($member)
                            if (Hash::check($request->subscription_pwd.SubscriptionController::$salt, $member->subscription_pwd))
                                $is_allowed = true;
                        
                        if ($is_allowed)
                        {
                            $user->member_id = $member->id;
                            $user->update();
                            $member->email = $auth_email;
                            $member->user_id = $user->id;
                            $member->update();
                        }
                        else
                        {
                            throw ValidationException::withMessages([
                                'email' => '新規登録専用IDまたはパスワードが正しくありません',
                            ]);
                        }
                    }
                    else
                    {
                        // ユーザーアカウントが存在する場合は、メンバーにメアドがなければ、エラー
                        if (User::count())
                        {
                            $member = Member::whereNull('deleted_at')->where('email', $auth_email)->first();
                            if ($member)
                            {
                                $member->email = $auth_email;
                                $member->user_id = $user->id;
                                $member->update();
                                $user->member_id = $member->id;
                                $user->update();
                                }
                            else
                            {
                                $user->delete();
                                throw ValidationException::withMessages([
                                    'email' => 'ユーザー登録可能なメールアドレスではありません',
                                ]);
                            }
                        }
                    }
                            
                    // メール送信
                    Mail::to($request->email)->send(new AccountCreatedMail($request->nickname, $request->email));
                }
            }

            // メアド・名前変更 or パスワード忘れ
            if (($request->process_type == "change_profile") || ($request->process_type == "change_profile_wo_email") || ($request->process_type == "reset_password"))
            {
                Log::debug("process_type:".$request->process_type);

                $auth_email_pre = $auth_email;
                if ($request->process_type == "change_profile")
                {
                    $auth_email_pre = $request->user()->email;  // 現ユーザーのメアド（既に暗号化済み）

                    // メアド変更
                    if ($auth_email != $auth_email_pre)
                    {
                        $user_new = User::whereNull('deleted_at')->where("email", $auth_email);
                        if ($user_new->exists())
                            // 変更先のメールアドレスが既に登録されている
                            throw ValidationException::withMessages([
                                'email' => __("This email address is already registered.")
                            ]);
                    }
                }

                $user = User::whereNull('deleted_at')->where("email", $auth_email_pre)->first();
                if ($user)
                {
                    Log::debug("user");
                    if ($request->has('nickname'))
                    {
                        Log::debug("nickname");
                        $user->name = $request->nickname;
                        $user->nickname = $request->nickname;
                    }
                    if ($request->has('name'))
                        $user->name = $request->name;

                    if ($request->has('password'))
                        $user->password = Hash::make($request->password);

                    // メアド変更の場合はemail_oldに古いものを退避
                    if ($auth_email != $auth_email_pre)
                        $user->email_old = $user->email;

                    $user->email = $auth_email;
                    $user->succeeded_at = Carbon::now();
                    $user->email_verified_at = Carbon::now();
                    $user->update();
                }
                else
                {
                    Log::debug("6 user is not found. ");
                    Log::debug("6 $auth_email_pre");
                    Log::debug("6 $auth_email");
                    // ワンタイムパスワード認証不一致エラーとする（実際はユーザーが存在しない）
                    throw ValidationException::withMessages([
                        'otpwd' => __("invalid one-time password.")
                    ]);
                }
            }

            event(new Registered($user));

            Auth::login($user);

            $email_old = $request->session()->get('email');
            $request->session()->put('email', $request->email);
//            Cookie::queue("email", $request->email, config('session.lifetime')); // 個人情報はcookieで保存
            if ($request->has("name"))
                $request->session()->put('name', $request->name);
            if ($request->has("nickname"))
                $request->session()->put('nickname', $request->nickname);

            Log::debug("return_url: " . $request->return_url);

            // カート追加時にゲストログイン/新規登録をした場合の後処理
            if (session('cart01_product_id') && session('cart01_product_option_id'))
                return redirect(route('cart.guest_store').'?product_id='.$request->session()->pull('cart01_product_id').'&product_option_id='.$request->session()->pull('cart01_product_option_id'));

            if ($request->process_type == "change_profile")
            {
                // メール送信
                Mail::to($request->email)->cc($email_old)->send(new AddressChangedMail($request->name, $request->email, $email_old));

                return redirect($request->return_url)->with('status', "profile-updated")->with("status_message", 'Updated');
            }
            if ($request->process_type == "reset_password")
                // メール送信
                Mail::to($request->email)->send(new PasswordChangedMail($user->name));

        }
        // else　は例外で通らない

        return redirect($request->return_url);
    }
}
