<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Codec;
use App\Models\Order;
use App\Lib\Common;
use Illuminate\Support\Facades\Log;

class ChangeRSAKeyController extends Controller
{
    //
    public function create()
    {
        return view('admin.change_rsa_key.create');
    }

    //
    public function confirm(Request $request)
    {
        
        $mt_ids = array();
        $user_emails = array();
        $user_emails_for_shop = array();
        $user_emails_new = array();
        $user_emails_for_shop_new = array();
        $order_emails = array();
        $order_emails_new = array();
        $order_names = array();
        $order_names_new = array();

        
        $orders = Order::whereNull('deleted_at')->get();
        $i = 0;
        foreach ($orders as $order)
        {
            if ($i>3)
                break;
            if ($order->mt_id_enc)
                $mt_ids[$i++] = Common::DecryptForEmail($order->mt_id_enc, 0, $request->private0_old);
            if ($order->mt_id_enc_demo)
                $mt_ids[$i++] = Common::DecryptForEmail($order->mt_id_enc_demo, 0, $request->private0_old);
        }

        $users = User::whereNull('deleted_at')->get();
        $i = 0;
        foreach ($users as $user)
        {
            if ($i >= 3)
                break;
            if ($request->private0_old)
                $user_emails[$i] = Common::DecryptForEmail($user->email, 0, $request->private0_old);
            if ($request->private1_old)
                $user_emails_for_shop[$i] = Common::DecryptForEmail($user->email_for_shop, 0, $request->private1_old);
            if ($request->public0_new != '')
            {
                $user_email = Common::EncryptForEmail($user_emails[$i], 0, $request->public0_new);
                $user_emails_new[$i] = Common::DecryptForEmail($user_email, 0, $request->private0_new);
            }
            if ($request->public1_new != '')
            {
                $user_email_for_shop = Common::EncryptForEmail($user_emails_for_shop[$i], 0, $request->public1_new);
                $user_emails_for_shop_new[$i] = Common::DecryptForEmail($user_email_for_shop, 0, $request->private1_new);
            }
            $i++;
        }

        $orders = Order::whereNull('deleted_at')->get();
        $i = 0;
        foreach ($orders as $order)
        {
            if ($i>3)
                break;
            if ($request->private2_old != '')
                $order_emails[$i] = Common::DecryptForEmail($order->email, 0, $request->private2_old);
            if ($request->public2_new != '')
            {
                $order_email = Common::EncryptForEmail($order_emails[$i], 0, $request->public2_new);
                $order_emails_new[$i] = Common::DecryptForEmail($order_email, 0, $request->private2_new);
            }
            if ($request->private2_old != '')
                if ($order_emails[$i])
                    $i++;
        }
        $i = 0;
        foreach ($orders as $order)
        {
            if ($i>3)
                break;
            if ($request->private3_old != '')
                $order_names[$i] = Common::DecryptForEmail($order->name, 0, $request->private3_old);
            if ($request->public3_new != '')
            {
                $order_name = Common::EncryptForEmail($order_names[$i], 0, $request->public3_new);
                $order_names_new[$i] = Common::DecryptForEmail($order_name, 0, $request->private3_new);
            }
            if ($request->private3_old != '')
                if ($order_names[$i])
                    $i++;
        }

        return view('admin.change_rsa_key.confirm', compact('request', 'mt_ids', 'user_emails', 'user_emails_for_shop', 'user_emails_new', 'user_emails_for_shop_new',
                                                                                                'order_emails', 'order_emails_new', 'order_names', 'order_names_new'));
    }


    // user->email, Order->email, Order->mt_id_enc, Order->mt_id_enc_demo
    // user->email_for_users, user->email_for_shop
    public function store(Request $request)
    {
        // まずはテーブル書き換え

        $orders = Order::whereNull('deleted_at')->get();
        foreach ($orders as $order)
        {
            if ($order->mt_id_enc)
            {
                $mt_id = Common::DecryptForEmail($order->mt_id_enc, 0, $request->private0_old);
                $order->mt_id_enc = Common::EncryptForEmail($mt_id, 0, $request->public0_new);

            }
            if ($order->mt_id_enc_demo)
            {
                $mt_id_demo = Common::DecryptForEmail($order->mt_id_enc_demo, 0, $request->private0_old);
                $order->mt_id_enc_demo = Common::EncryptForEmail($mt_id_demo, 0, $request->public0_new);
            }
            $order->save();
        }

        $users = User::whereNull('deleted_at')->get();
        foreach ($users as $user)
        {
            $user_email_dec = Common::DecryptForEmail($user->email, 0, $request->private0_old);
            $user_emails_for_shop_dec = Common::DecryptForEmail($user->email_for_shop, 0, $request->private1_old);
            $user_emails_for_users_dec = Common::DecryptForEmail($user->email_for_users, 0, $request->private1_old);
            if ($request->public0_new != '')
            {
                $user->email = Common::EncryptForEmail($user_email_dec, 0, $request->public0_new);
            }
            if ($request->public1_new != '')
            {
                $user->email_for_shop = Common::EncryptForEmail($user_emails_for_shop_dec, 0, $request->public1_new);
                $user->email_for_users = Common::EncryptForEmail($user_emails_for_users_dec, 0, $request->public1_new);
            }
            $user->update();
        }

        $orders = Order::whereNull('deleted_at')->get();
        foreach ($orders as $order)
        {
            if ($order->email)
            {
                $order_email = Common::DecryptForEmail($order->email, 0, $request->private2_old);
                if ($request->public2_new != '')
                    $order->email = Common::EncryptForEmail($order_email, 0, $request->public2_new);
            }
            $order->save();
        }
        foreach ($orders as $order)
        {
            if ($order->name)
            {
                $order_name = Common::DecryptForEmail($order->name, 0, $request->private3_old);
                if ($request->public3_new != '')
                    $order->name = Common::EncryptForEmail($order_name, 0, $request->public3_new);
            }
            $order->save();
        }


        // UserMail
        if (($request->public0_new != '') && ($request->private0_new != ''))
        {
            $codec = Codec::FindOrFail(0);
            $codec->encode = $request->public0_new;
            $codec->decode = null;
            $codec->enc_decode = base64_encode(Common::Encode(base64_decode($request->private0_new)));
            $codec->update();
        }

        // CreatorMail
        if (($request->public1_new != '') && ($request->private1_new != ''))
        {
            $codec = Codec::FindOrFail(1);
            $codec->encode = $request->public1_new;
            $codec->decode = null;
            $codec->enc_decode = base64_encode(Common::Encode(base64_decode($request->private1_new)));
            $codec->update();
        }

        // OrderMail
        if (($request->public2_new != '') && ($request->private2_new != ''))
        {
            $codec = Codec::FindOrFail(2);
            $codec->encode = $request->public2_new;
            $codec->decode = null;
            $codec->enc_decode = base64_encode(Common::Encode(base64_decode($request->private2_new)));
            $codec->update();
        }

        // OrderName
        if (($request->public3_new != '') && ($request->private3_new != ''))
        {
            $codec = Codec::FindOrFail(3);
            $codec->encode = $request->public3_new;
            $codec->decode = null;
            $codec->enc_decode = base64_encode(Common::Encode(base64_decode($request->private3_new)));
            $codec->update();
        }

        // 入力は素の$privatekey
        // 保存は$enc_privatekey

        return view('admin.change_rsa_key.create');
    }
}
