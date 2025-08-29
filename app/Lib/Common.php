<?php
namespace App\Lib;
use App\Models\Codec;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

// RSA公開鍵暗号化
// https://kaworu.jpn.org/security/PHP%E3%81%A7%E9%8D%B5%E3%83%9A%E3%82%A2%E3%82%92%E4%BD%9C%E6%88%90%E3%81%99%E3%82%8B%E6%96%B9%E6%B3%95

class Common
{
    public static $email_org = "";

        /**
     * LINEへの通知
     *
     * @param $message
     *
     * @return void
     */
    public static function LineNotify( $message = '' , $title = '', $line_notify_token) {
        Log::debug('LineNotify(): '.$line_notify_token);
        $url = "https://notify-api.line.me/api/notify";
        $ch  = curl_init(); // はじめ
        curl_setopt( $ch, CURLOPT_URL, $url );
        curl_setopt( $ch, CURLOPT_VERBOSE, 0 ); // 詳細を表示しない
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );//変数に保存する
        curl_setopt( $ch, CURLOPT_HEADER, true ); // ヘッダも出力したい場合

        curl_setopt( $ch, CURLOPT_HTTPHEADER,
            array( 'Authorization: Bearer ' . $line_notify_token ) );


        $post_data = array( 'message' => $title . "\n" . $message );

        curl_setopt( $ch, CURLOPT_POST, true );
        curl_setopt( $ch, CURLOPT_POSTFIELDS, http_build_query( $post_data ) );

        $res = curl_exec( $ch ); //実行
        curl_close( $ch ); //終了
    }

    // phash用のハッシュ関数
    public static function HashForPHash($email)
    {
        $str = "a98npy)Q" . $email . "Aee#wqo923qc9pa8Q";
        for ($i=0; $i<7; $i++)
        {
            $str = "awaw9W3(!" . hash('sha512', $str);
        }
        $str = hash('sha512', $str);
        return $str;
    }

    // Email用のハッシュ関数
    public static function HashForEmail($email)
    {
        $str = "2q35825tpata3" . $email;
        for ($i=0; $i<10; $i++)
        {
            $str = hash('sha512', $str);
        }
        return $str;
    }

    // RSA公開鍵生成
    public static function RSA_KeyGen()
    {

        $config = array (
            "digst_alg" => "sha512",
            "private_key_bits" => 4096,
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
        );
        // Create the keypair
        $res=openssl_pkey_new($config);

        // Get private key
        openssl_pkey_export($res, $privatekey);

        // Get public key
        $publickey_detail=openssl_pkey_get_details($res);
        $publickey=$publickey_detail["key"];

        $fp = fopen("..\RSA_key.txt", 'w');
        fputs($fp, "--- private key ---". PHP_EOL);
        fputs($fp, base64_encode($privatekey). PHP_EOL);
        fputs($fp, "--- public key ---". PHP_EOL);
        fputs($fp, base64_encode($publickey). PHP_EOL);
        fclose($fp);

        echo "--- private key ---", PHP_EOL;
        echo $privatekey, PHP_EOL;
        echo base64_encode($privatekey), PHP_EOL;
        echo "--- public key ---", PHP_EOL;
        echo $publickey, PHP_EOL;
        echo base64_encode($publickey), PHP_EOL;
        echo "--- detail ---", PHP_EOL;
        echo $publickey_detail['bits'], PHP_EOL;
        echo $publickey_detail['type'], PHP_EOL;


    }

    public static function DecryptForEmail($email_enc, $idx = 0, $privatekey_in0 = '')
    {
        $privatekey_in = $privatekey_in0;
        if (session()->has('phash') && (Auth::user()->enc_name_key))
        {
            $AES_key_str = base64_encode(hex2bin(session()->get('phash')));
            $privatekey_in = openssl_decrypt(Auth::user()->enc_name_key, "aes-256-ecb", $AES_key_str );
        }

        $codec = Codec::FindOrFail($idx);
        if ($codec->decode)
            $privatekey = base64_decode($codec->decode);
        else
        {
            if ((4000 < strlen($privatekey_in)) && (strlen($privatekey_in) < 5000))
                $privatekey = base64_decode($privatekey_in);
            else
                if (strlen($privatekey_in) >= 5000)
                    $privatekey = Common::Decode(base64_decode($privatekey_in));
                else
                {
                    if (strlen($privatekey_in . $codec->enc_decode) >= 5830)
                        $privatekey = Common::Decode(base64_decode($privatekey_in . $codec->enc_decode));
                    else
                        return '';
                }
        }
        if ($email_enc)
        {
            try {
                $email_enc2 = base64_decode($email_enc);
                openssl_private_decrypt($email_enc2, $decripted, $privatekey, OPENSSL_NO_PADDING);
                $email_len = (int)Substr($decripted, 0, 3);
                $total_len = Strlen($decripted);
                $head_str = Substr($decripted, 0, intdiv($total_len - $email_len - 2, 2)).'&';
                $tail_str = '&'.Substr($decripted, intdiv($total_len - $email_len - 2, 2) + $email_len + 2);
                $email_str = str_replace($head_str, '', $decripted);
                $email_str = str_replace($tail_str, '', $email_str);
            } catch (Exception $e) {
                Log::error('捕捉した例外: ' . $e->getMessage());
                $email_str = "";
            }
        }
        else
            $email_str = $email_enc;
//        Log::Debug('email_str='.$email_str);
        return $email_str;
    }

    // Email用の公開鍵暗号化関数
    public static function EncryptForEmail($email, $idx = 0, $publickey_in = '')
    {
        if (($email == NULL) || ($email == ''))
            return NULL;

        $padding = "d8xJ1/vZzxgXHUYtmjHtTnVQIr4YycTzRHd5zX7p664ZA25WdpGiw5VaShlKs2HQR2xDnb58ym0jkowEsmuGwL0OcjGLzbhUbo2022rzzEZCVqkJXw2iNyO7VZVq7yvZRysvH0n/FkrA66pVDlFAoWfnM/NDTGgB5pZF3OHhQZ10cc236ZaarO9DKQ44Oa49wbw7G0neIfHAxR1uIlnDWtXimgNdxiFzyve7DegsbDWmCTKBOgQXitu0/vysaOjAad/VAQvgfAk/puwvu38ILl0uG/rHY1nxe4FokSQi4hEoCRQcFrBfgwsuI0U0Z1KxSyHsXjmQ1/ZkUVjUQogxMldoAj1NURWdABKZFpwrLtsicOxFVvfb5Lg0NEO2wcc7sHcVecmMii9GwyvKVQmFjvazzVFH0AEfreWhpNZ2lZqgSoz3ZOAMON8W3VyT7MYNhS47udqv5ppLnpCsgoxZVsfln4HVIHaxEC2Sg8/AdDzdKssiw1s9TysqBye94l+f";
//        $padding = "J1/vZzxgXHUYtmjHtTnVQIr4YycTzRHd5zX7p664ZA25WdpGiw5VaShlKs2HQR2xDnb58ym0jkowEsmuGwL0OcjGLzbhUbo2022rzzEZCVqkJXw2iNyO7VZVq7yvZRysvH0n/FkrA66pVDlFAoWfnM/NDTGgB5pZF3OHhQZ10cc236ZaarO9DKQ44Oa49wbw7G0neIfHAxR1uIlnDWtXimgNdxiFzyve7DegsbDWmCTKBOgQXitu0/vysaOjAad/VAQvgfAk/puwvu38ILl0uG/rHY1nxe4FokSQi4hEoCRQcFrBfgwsuI0U0Z1KxSyHsXjmQ1/ZkUVjUQogxMldoAj1NURWdABKZFpwrLtsicOxFVvfb5Lg0NEO2wcc7sHcVecmMii9GwyvKVQmFjvazzVFH0AEfreWhpNZ2lZqgSoz3ZOAMON8W3VyT7MYNhS47udqv5ppLnpCsgoxZVsfln4HVIHaxEC2Sg8/AdDzdKssiw1s9TysqBye94l+f";
        if (Codec::Find($idx) == null)
            abort(403, "Codec($idx) not found");
        $publickey = Codec::FindOrFail($idx)->encode;
        if ($publickey_in != '')
            $publickey = $publickey_in;

        $total_len = Strlen($padding);
        $email_len = Strlen($email);
        $head_str = Substr($padding, 0, intdiv($total_len - $email_len - 2, 2));
        $tail_str = Substr($padding, intdiv($total_len - $email_len - 2, 2) + $email_len + 2);
        $email_len_str = sprintf("%03d", $email_len);
        $email_padding = $email_len_str . Substr($head_str, 0, Strlen($head_str)-3) . "&" . $email . "&" . $tail_str;
//        $email_padding = $head_str . "&" . $email . "&" . $tail_str;
        $email_padding = Substr($email_padding, 0, $total_len);

        // 暗号化
        openssl_public_encrypt($email_padding, $encripted, base64_decode($publickey), OPENSSL_NO_PADDING);
        $encripted_str = base64_encode($encripted);
//            Log::Debug('email='.$email);
//            Log::Debug('encripted_str:'.$encripted_str);

        return $encripted_str;
    }

    // ユーザー用の公開鍵暗号化関数（user->name用）
    public static function EncryptForUserName($name)
    {
        if ($name == NULL)
            return NULL;
        if (env('ENCODE_USER_NAME'))
            return Common::EncryptForEmail($name, 0);
        return $name;
    }

    // ユーザー用の公開鍵暗号化関数（user->email用）
    public static function EncryptForUserEmail($email)
    {
        if ($email == NULL)
            return NULL;
        if (env('ENCODE_USER_EMAIL'))
            return Common::EncryptForEmail($email, 0);
        return $email;
    }

    // MT4,5ID用の公開鍵暗号化関数
    public static function EncryptForMtId($id)
    {
        if (env('ENCODE_ACCOUNT_NUMBER'))
            return Common::EncryptForEmail(str($id), 0);
        return str($id);
    }

    // ユーザー用の公開鍵復号関数（user->name用）
    public static function DecryptForUserName($enc_name, $key = '')
    {
        if ($enc_name == NULL)
            return NULL;
        if (env('ENCODE_USER_NAME'))
            return Common::DecryptForEmail($enc_name, 0, $key);
        return $enc_name;
    }

    // ユーザー用の公開鍵復号関数（user->email用）
    public static function DecryptForUserEmail($enc_email, $key = '')
    {
        if ($enc_email == NULL)
            return NULL;
        if (env('ENCODE_USER_EMAIL'))
            return Common::DecryptForEmail($enc_email, 0, $key);
        return $enc_email;
    }

    // MT4,5ID用の公開鍵復号関数
    public static function DecryptForMtId($enc_id, $key = '')
    {
        if (env('ENCODE_ACCOUNT_NUMBER'))
            return Common::DecryptForEmail($enc_id, 0, $key);
        return $enc_id;
    }

    public static function Encode($in)
    {
        $method = "AES-256-CBC";
        $key = base64_decode(config('codec.es.key'));
        $iv  = base64_decode(config('codec.es.iv'));
        $options = 0;

        $enc = openssl_encrypt($in, $method, $key, $options, $iv);

        return $enc;
    }

    public static function Decode($in)
    {
        $method = "AES-256-CBC";
        $key = base64_decode(config('codec.es.key'));
        $iv  = base64_decode(config('codec.es.iv'));
        $options = 0;

        $dec = openssl_decrypt($in, $method, $key, $options, $iv);

        return $dec;
    }

    // 有効期限用ハッシュ関数
    public static function HashForExpired(string $expired_str, string $mt_id_str, string $padding1, string $padding2): string
    {
        $in_str = $padding1 . $expired_str . $padding2 . $mt_id_str;
//        $in_str = substr($in_str, 0, 256);
        Log::debug($in_str);
        Log::debug(hash('sha256', $in_str));
        return hash('sha256', $in_str);
    }

    public static function GetRegistKey($id)
    {
        $order_id = $id;
        $str = Str::random(4) . sprintf("%x", $order_id) . Str::random(4);

        return $str;
    }

    public static function GetProductKey($id)
    {
        $product_id = $id;
        $str = Str::random(4) . sprintf("%x", $product_id) . Str::random(4);
        $str = str_replace("&", ")", $str);
        $str = str_replace("=", "-", $str);

        return $str;
    }

    // 認証テーブル用のEmailを取得
    public static function GetEmail($email)
    {
        return Common::EncryptForEmail($email);
    }


    // 日付文字列
    public static function GetDateTimeStr($datetime, $format = 'Y-m-d H:i:s')
    {
        if ($datetime)
            return (new \Carbon\Carbon($datetime))->format($format);
        return "------------";
    }

    // 日付文字列
    public static function GetDateStr($datetime, $format = 'Y-m-d')
    {
        if ($datetime)
            return (new \Carbon\Carbon($datetime))->format($format);
        return "-------";
    }

    public static function GetAffiliateId($id)
    {
        $str = Str::random(4) . sprintf("%x", $id) . Str::random(4);

        return $str;
    }
}
