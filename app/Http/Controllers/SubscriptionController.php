<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\CreateMemberMail;

class SubscriptionController extends Controller
{
//    static $Remotes = ' 127.0.0.1 222.151.216.98 222.151.216.99 222.151.216.100 116.58.191.14 219.94.220.146 219.94.220.162 219.94.220.178 219.94.220.194 219.94.220.210 219.94.220.147 ';
    static $Remotes = ' 133.32.133.77 163.43.117.166 163.43.104.50 222.151.216.98 222.151.216.99 222.151.216.100 116.58.191.14 219.94.220.146 219.94.220.162 219.94.220.178 219.94.220.194 219.94.220.210 219.94.220.147 ';
    static $salt = 'zzzzzzzzzzzzzzzzzzzzzzzzzz';

    // 専用ハッシュ関数
    public static function hash($in)
    {
        $hash = Hash::make($in . SubscriptionController::$salt);
//        $hash = Hash::make($in);
        Log::debug(Hash::check($in . SubscriptionController::$salt, $hash));
        return $hash;
    }

    # リモートIPをテストする。
    private function testRemote($addr)
    {
        log::debug('IP: ' . $addr);
        log::debug('IP2: ' . $_SERVER['REMOTE_ADDR']);
        return (strpos(SubscriptionController::$Remotes, $addr)===false)? 1 : 0;
    }

    # ユーザ追加ロジック
    private function addUser(Request $request)
    {
        // 同じIDがあったらパスワードを上書きして、フラグを立てる
        // ※ただし、新規追加時、パスワードが空欄なら、自動生成フラグが立っていたら自動生成
        //        パスワードを更新しない（member2フラグが立っていて
        $Flag = 0;
        try
        {
            $member = Member::where('subscription_id', $request->id)->first();  // deleted_atは見ない

            // 既に登録済み
            if ($member)
            {
                $Flag = 1;
                $pw = $request->pw;

                // パスワードが空欄なら、
                if ($pw == false)
                {
                    // 自動生成フラグが立っていたら、自動生成する
                    if ($request->gen_pw)
                    {
                        $pw = Str::random(12);

                        // メール送信
                        Mail::to($request->id)->bcc(config('mail.bcc.address'))->send(new CreateMemberMail($request->id, $pw));
                    }
                    else
                        return '1FS';   // エラー時

                }
                
                // パスワードが空欄でないなら、パスワード
                if ($pw)
                    $member->subscription_pwd = SubscriptionController::hash($pw);

                $member->expired_at = null;
                $member->deleted_at = null;
                $member->member2 = $request->has('member2');
                if ($request->has('1month_free'))
                {
                    $member->expired_at = (new Carbon($member->created_at))->addMonth(2);
                    if ((new Carbon($member->expired_at)) < Carbon::now()->addMonth(1))
                        $member->expired_at = Carbon::now()->addMonth(1);
                }
                $member->update();
                if ($member->user_id != null)
                {
                    $user = User::Find($member->user_id);
                    if ($user)
                    {
                        $user->deleted_at = null;
                        $user->update();
                    }                 
                }
            }
            else    // 新規作成
            {
                $pw = $request->pw;

                // パスワードが空欄なら、
                if ($pw == false)
                {
                    // 自動生成フラグが立っていたら、自動生成する
                    if ($request->gen_pw)
                    {
                        $pw = Str::random(12);

                        // メール送信
                        Mail::to($request->id)->bcc(config('mail.bcc.address'))->send(new CreateMemberMail($request->id, $pw));
                    }
                    else
                        return '1FS';   // エラー時

                }

                Member::create([
                    'subscription_id'   => $request->id,
                    'subscription_pwd'  => SubscriptionController::hash($pw),
                    'member2'           => $request->has('member2'),
                ]);
            }


            return $Flag ? '0RP' : '0OK';
        }
        catch ( \Exception $ex )
        {
            Log::debug($ex);
            return '1FS';   // エラー時
        }
    }

    # ユーザ削除ロジック
    private function delUser(Request $request)
    {
        // 同じIDがあったら削除してフラグを消す
        $Flag = 1;
        try
        {
            $member = Member::whereNull('deleted_at')->where('subscription_id', $request->id)->first();
            if ($member)
            {
                if (($member->member2 == false) && ($member->expired_at == null))
                {
                    $Flag = 0;
                    $member->deleted_at = Carbon::now();
                    $member->update();
                    if ($member->user_id !== null)
                    {
                        $user = User::Find($member->user_id);
                        if ($user)
                        {
                            $user->deleted_at = Carbon::now();
                            $user->update();
                        }                 
                    }
                }
                else
                    Log::debug('member2 cannot be deleted.');
            }

            return $Flag ? '0NF' : '0OK';
        }
        catch ( \Exception $ex )
        {
            return '1FS';   // エラー時
        }
    }

    # ユーザテストロジック
    private function testUser(Request $request)
    {
        // 同じIDがあったらフラグを消す
        $Flag = 1;
        try
        {
            $member = Member::whereNull('deleted_at')->where('subscription_id', $request->id)->first();
            if ($member)
                $Flag = 0;
            return $Flag ? '0NF' : '0OK';
        }
        catch ( \Exception $ex )
        {
            return '1FS';   // エラー時
        }
    }

    //
    public function post(Request $request)
    {
        // 
        log::debug('action: ' . $request->action);
        log::debug('id: ' . $request->id);
        if ($this->testRemote($request->ip())) {
            return '2RH';
        } else if (!$request->has('action')) {
            return '2FM';
        } else {
            if ($request->action == 'add') {
                return $this->addUser($request);
            } else if ($request->action == 'del') {
                return $this->delUser($request);
            } else if ($request->action == 'test') {
                return $this->testUser($request);
            } else {
                return '2AC';
            }
        }
    }
}
