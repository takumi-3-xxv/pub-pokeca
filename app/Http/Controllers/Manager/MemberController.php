<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Lib\Common;

class MemberController extends Controller
{
    // ユーザー一覧
    public function index(Request $request)
    {
        return $this->index_core($request, 'member');
    }

    // ユーザー一覧
    public function index2(Request $request)
    {
        return $this->index_core($request, 'member2');
    }

    // ユーザー一覧
    private function index_core(Request $request, $user_status)
    {
        $users = User::where($user_status, true)->get();
        $list_name = ($user_status=='member')? 'Members' : 'Members2';
        $route_send_prefix = 'manager';
        return view('user_status.index', compact('users', 'user_status', 'list_name', 'route_send_prefix'));
    }

    // ユーザー登録・削除
    public function create(Request $request)
    {
        return $this->create_core($request, 'Members', 'member');
    }

    // ユーザー登録・削除
    public function create2(Request $request)
    {
        return $this->create_core($request, 'Members2', 'member2');
    }

    // ユーザー登録・削除
    private function create_core(Request $request, $list_name, $user_status)
    {
        $route_send_prefix = 'manager';

        if ($request->has('email')) // post
        {
            $user = User::get()->where('email', Common::GetEmail($request->email))->first();

            if ($user)
            {
                $regist_flag = !$user->$user_status;
                $email = $request->email;
                $return_name = __($list_name);
                $return_url = route('manager.' . $user_status . '.index');
                return view('user_status.create', compact('user', 'user_status', 'email', 'regist_flag', 'route_send_prefix', 'return_name', 'return_url'));
            }
            else
                throw ValidationException::withMessages([
                    'email' => __('no user has this email.'),
                ]);
            
        }
        else
        {
            if ($user_status == 'member')
                return view('manager.member.create', compact('request'));
            else
            {
                $user = NULL;
                $route_send_prefix = 'manager';
                return view('user_status.create', compact('user', 'user_status', 'route_send_prefix'));
            }
        }
    }

    // レジストキー発行
    public function store_key(Request $request)
    {
//        dd($request);
        if ($request->has('regist_key'))
        {
            $request->validate([
                'regist_key'    => ['required', 'string', 'min:10', 'max:255'],
            ]);

            Member::create([
                'regist_key'    => $request->regist_key,
            ]);

            $request->session()->flash('stored', '1');
            $request->session()->flash('regist_key', $request->regist_key);

            return redirect(route('manager.member.create'));
        }
        else
        {
            $request->validate([
                'email2'    => ['required', 'email'],
            ]);

            $auth_email = Common::GetEmail($request->email2);
            $user = User::whereNull('deleted_at')->where('email', $auth_email);
            $member = Member::whereNull('deleted_at')->where('email', $auth_email);
            $count = $user->count() + $member->count();
            if ($count == 0)
            {
                Member::create([
                    'email'         => $auth_email,
                ]);

                $request->session()->flash('stored', '1');
                $request->session()->flash('regist_email', $request->email);
            }
            else
            {
                throw ValidationException::withMessages([
                    'email' => ($user->count()? 'このメールアドレスは既にユーザーが利用中です' : 'このメールアドレスは既に新規ユーザー登録可能です'),
                ]);
            }
        }

        return redirect(route('manager.member.create'));
    }

    // 会員閲覧権限の登録
    public function store(Request $request)
    {
        return $this->store_core($request, 'member');
    }

    // 会員閲覧権限の登録
    public function store2(Request $request)
    {
        return $this->store_core($request, 'member2');
    }

    // 会員閲覧権限の登録
    private function store_core(Request $request, $user_status)
    {
        $manager = User::findOrFail($request->user_id);

        // 運営者判定
        if ($manager->user_status == $request->regist_flag)
            abort(404);

        // メールアドレス認証
        if ($manager->email != Common::GetEmail($request->email))
            abort(404);

        // 登録
        $manager->$user_status = $request->regist_flag;
        $manager->save();
        
        $regist_flag = $request->regist_flag;
        $return_name = $request->return_name;
        $return_url = $request->return_url;

        return redirect(route('user_status.stored'))
        ->with('user_status', $user_status)->with('regist_flag', $regist_flag)->with('return_name', $return_name)->with('return_url', $return_url);
    }
}
