<?php

namespace App\Http\Controllers\Admin;

use App\Lib\Common;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    // 管理者一覧
    public function index(Request $request): View
    {
        $users = User::get()->where('admin', true);
        $user_status = 'admin';
        $list_name = 'Admins';
        $route_send_prefix = 'admin';
        return view('user_status.index', compact('users', 'user_status', 'list_name', 'route_send_prefix'));
    }

    // 管理者登録・削除
    public function create(Request $request)
    {
        // Viewに送るパラメータ
        $user_status = 'admin';
        $route_send_prefix = 'admin';

        if ($request->has('email')) // post
        {
            $user = User::get()->where('email', Common::GetEmail($request->email))->first();

            if ($user)
            {
                $regist_flag = !$user->$user_status;
                $email = $request->email;
                $return_name = __('Admins');
                $return_url = route('admin.admin.index');
                return view('user_status.create', compact('user', 'user_status', 'email', 'regist_flag', 'route_send_prefix', 'return_name', 'return_url'));
            }
            else
                throw ValidationException::withMessages([
                    'email' => __('no user has this email.'),
                ]);
        }
        else    // get
        {
            $user = NULL;
            return view('user_status.create', compact('user', 'user_status', 'route_send_prefix'));
        }
    }

    // 管理者登録
    public function store(Request $request)
    {
        Log::debug('admin.admin.store');
        $admin = User::findOrFail($request->user_id);
        Log::debug('admin.admin.store2');

        // 管理者判定
        if ($admin->admin == $request->regist_flag)
            abort(404);
        Log::debug('admin.admin.store3');

        // メールアドレス認証
        if ($admin->email != Common::GetEmail($request->email))
            abort(404);
        Log::debug('admin.admin.store4');

        // 登録
        $admin->admin = $request->regist_flag;
        $admin->save();
        
        $user_status = 'admin';
        $regist_flag = $request->regist_flag;
        $return_name = $request->return_name;
        $return_url = $request->return_url;
        return redirect(route('user_status.stored'))
        ->with('user_status', $user_status)->with('regist_flag', $regist_flag)->with('return_name', $return_name)->with('return_url', $return_url);
    }

}
