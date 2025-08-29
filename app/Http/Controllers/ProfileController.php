<?php

namespace App\Http\Controllers;

use App\Lib\Common;
use App\Mail\AccountDeletedMail;
use App\Models\User;
use App\Http\Controllers\Manager\UserController;
use App\Http\Requests\Auth\OneTimePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        Log::debug("99 edit");
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update_otpwd(OneTimePasswordRequest $request)//: RedirectResponse
    {
        Log::debug("99 update");
        // 例外で戻ってきた場合はGetに飛ばす
        if ($request->session()->has("errors"))
            return $this->update_otpwd_get($request);

        // DB登録するデータ$auth_***を作成
        $auth_email = Common::GetEmail($request->email);

        $is_dirty = false;
        if ($request->user()->email != $auth_email)
            $is_dirty = true;
        if ($request->has("name"))
            if ($request->user()->name != $request->name)
                $is_dirty = true;
        if ($request->has("nickname"))
            if ($request->user()->nickname != $request->nickname)
                $is_dirty = true;

        // フォームに変更がないとき
        if ( !$is_dirty )
        {
            Log::debug("no update");
            return Redirect::route('profile.edit')->with('status', "profile-updated")->with("status_message", 'Not changed.');
        }

        // ワンタイムパスワードメール送信
        $process_type = ($request->user()->email != $auth_email)? "change_profile" : "change_profile_wo_email";
        $request->sendOneTimePassword("ProfileStoreOtpwd", $auth_email, $process_type);

        return view('auth.register-step2', ["process_type" => $process_type, "post_url" => route("register.update"), "from_url" => route("profile.edit"), "return_url" => route("profile.edit"), "request" => $request]);
    }

    public function update_otpwd_get(OneTimePasswordRequest $request)
    {
        $auth_email = Common::GetEmail($request->email);
        $process_type = ($request->user()->email != $auth_email)? "change_profile" : "change_profile_wo_email";
        return view('auth.register-step2', ["process_type" => $process_type, "post_url" => route("register.update"), "from_url" => route("profile.edit"), "return_url" => route("profile.edit"), "request" => $request]);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        // ソフトデリート
        UserController::soft_delete_user($user);

        // メール送信
        Mail::to($request->session()->get('email'))->send(new AccountDeletedMail($user->nickname, $request->session()->get('email')));

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to(route("root"));
    }
}
