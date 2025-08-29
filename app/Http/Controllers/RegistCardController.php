<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Pack;
use App\Models\Category;
use App\Models\Rarity;
use App\Models\PriceHistory;
use App\Models\ModelNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class RegistCardController extends Controller
{
    private function MakeCards2(&$cards2, &$n, $i, $card, $json_str,$img_hash='', $flag=false/*送信済みフラグ*/)
    {
        $cards2[$n]['id']           = $card->id;
        $cards2[$n]['alt']          = $json_str['alt'][$i];
        $cards2[$n]['ImgURL']       = $json_str['ImgURL'][$i];
        $extensions = substr($cards2[$n]['ImgURL'], strrpos($cards2[$n]['ImgURL'], '.'));
        $pos = strpos($extensions, '?');
        if ($pos !== false)
            $extensions = substr($extensions, 0, $pos);
        $cards2[$n]['ImgFile']      = (string)($card->id) . $extensions;
        $cards2[$n]['ImgHash']      = '';
        $cards2[$n]['ImgIconHash']  = $card->ImgIconHash;
        $cards2[$n]['sent']         = $flag;
        $n++;
    }

    // カード画像を登録
    public function post_img(Request $request)
    {
        log::debug('post_img()');
        if ($request->key != 'fomw9t()YQQr;o3wWTWIWo82;rwaeto3ata;ohgr/r)')
            abort(404);

        $cards2 = json_decode($request->img_table, true);
        log::debug($request);

        for ($i=0; $i<count($cards2['ImgURL']); $i++)
        {
            // アップロードされたファイルの取得
            if ($request->has('file'.$cards2['id'][$i]))
            {
                $card = Card::whereNull('deleted_at')->FindOrFail($cards2['id'][$i]);
                if (!$card->img_edited)
                {
                    log::debug('has:'.$cards2['id'][$i]);
                    $image = $request->file('file'.$cards2['id'][$i]);
                    // ファイルの保存とパスの取得
                    $path = isset($image) ? $image->storeAs('public/images/cards', $cards2['ImgFile'][$i]) : '';
                    $cards2['sent'][$i] = isset($image);
                    $card->ImgFile = $cards2['ImgFile'][$i];
                    $card->update();
                }
            }
        }

        log::debug($cards2);
        return view('cards.posted', compact('cards2'));
    }

    // カード買取金額を登録
    public function post(Request $request)
    {
        log::debug('post()');
        if ($request->key != 'fomw9t()YQQr;o3wWTWIWo82;rwaeto3ata;ohgr/r)')
            abort(404);

        $json_str = json_decode($request->card_table, true);
        log::debug($request->all());

        $cards2 = [];
        $n = 0;
        $category_id = Category::whereNull('deleted_at')->where('name', $request->category)->first()->id;

        for ($i=0; $i<count($json_str['ImgURL']); $i++)
        {
            if (($request->category != 'supply') && ($request->category != 'pack'))
            {
                if (!$json_str['パック'][$i])
                    $json_str['パック'][$i] = '不明';
                if (!$json_str['レアリティ'][$i])
                    $json_str['レアリティ'][$i] = '不明';

                // パック名追加
                if (Pack::whereNull('deleted_at')->where('name', $json_str['パック'][$i])->first() == null)
                {
                    Pack::create([
                        'name' => $json_str['パック'][$i],
                    ]);
                }
                // 型番追加
                if (ModelNumber::whereNull('deleted_at')->where('name', $json_str['型番'][$i])->first() == null)
                {
                    ModelNumber::create([
                        'name' => $json_str['型番'][$i],
                    ]);
                }
                // レアリティ名追加
                if (Rarity::whereNull('deleted_at')->where('name', $json_str['レアリティ'][$i])->first() == null)
                {
                    Rarity::create([
                        'name' => $json_str['レアリティ'][$i],
                    ]);
                }
                log::debug(($json_str['パック'][$i]));
            }

            $card = Card::whereNull('deleted_at')->where('alt', $json_str['alt'][$i])->first();

            // 新規と変更あるImgHashのレコードを記録しておいて、最後に出力する

            if ($card)  // 情報更新
            {
                if ($card->org_category_id == null)
                {
                    // 'new'カテゴリ以外のとき、元のデータベースが'new'カテゴリなら、直近5時間以内の更新があればカテゴリを上書きしない
                    $dt_recent = Carbon::now()->addHours(-5);
                    Log::debug("dt_recent = " . $dt_recent);
                    if (!(($request->category != 'new') && ($card->category->name == 'new') && ($card->updated_at >= $dt_recent)))
                    {
                        Log::debug("category changed: " . $card->category_id . "->" . $category_id . "[" . $card->id . "]");
                        $card->category_id  = $category_id;
                    }
                }

                if ($card->org_name == null)
                    $card->name             = $json_str['カード名/商品名'][$i];
                $card->price            = $json_str['買取価格'][$i];
                $card->price_at         = Carbon::now();
                $card->ImgURL           = $json_str['ImgURL'][$i];
//                $card->ImgHash      = $json_str['ImgHash'][$i];

                if (($request->category != 'supply') && ($request->category != 'pack'))
                {
                    $card->model_number_id  = ModelNumber::whereNull('deleted_at')->where('name', $json_str['型番'][$i])->first()->id;
                    $card->pack_id          = Pack::whereNull('deleted_at')->where('name', $json_str['パック'][$i])->first()->id;
                    $card->rarity_id        = Rarity::whereNull('deleted_at')->where('name', $json_str['レアリティ'][$i])->first()->id;
                }

                // 変更があるときだけ、PriceHistoryを追加
                $history = PriceHistory::whereNull('deleted_at')->where('card_id', $card->id)->latest()->first();
                if ((!$history) || ($history->price != $card->price))
                {
                    PriceHistory::create([
                        'card_id'   => $card->id,
                        'price'     => $card->price,
                    ]);
                }
                else // 価格更新日修正
                if ($history)
                {
                    $card->price_at = $history->created_at;
                }

                $card->touch(); // updateでは更新されない！

                if ($history && ($history->price == $card->price))
                {
                    $history ->holded_at = Carbon::now();
                    $history->update();
                }


                // 画像に変更がある場合は$cards2に保存
                if ((env('UPDATE_IMG') && (($json_str['ImgIconHash'][$i] == '') || ($card->ImgIconHash != $json_str['ImgIconHash'][$i])))
                    || ($card->ImgFile === null))
                {
                    $this->MakeCards2($cards2, $n, $i, $card, $json_str);
                }
            }
            else        // 新規登録
            {
                $is_card = (($request->category != 'supply') && ($request->category != 'pack'));
                $card = Card::create([
                    'name'              => $json_str['カード名/商品名'][$i],
                    'category_id'       => $category_id,
                    'model_number_id'   => $is_card? ModelNumber::whereNull('deleted_at')->where('name', $json_str['型番'][$i])->first()->id : null,
                    'pack_id'           => $is_card? Pack::whereNull('deleted_at')->where('name', $json_str['パック'][$i])->first()->id : null,
                    'rarity_id'         => $is_card? Rarity::whereNull('deleted_at')->where('name', $json_str['レアリティ'][$i])->first()->id : null,
                    'price'             => $json_str['買取価格'][$i],
                    'price_at'          => Carbon::now(),
                    'ImgURL'            => $json_str['ImgURL'][$i],
                    'alt'               => $json_str['alt'][$i],
                    'ImgIconHash'       => $json_str['ImgIconHash'][$i],
                ]);

                PriceHistory::create([
                    'card_id'   => $card->id,
                    'price'     => $card->price,
                ]);

                // $cards2に保存
                {
                    $this->MakeCards2($cards2, $n, $i, $card, $json_str);
                }
            }

            // 前日比などの更新
            $this->UpdatePriceDiff($card);
        }
        log::debug($cards2);

        return view('cards.posted', compact('cards2'));
    } 

    // 前日比などの更新
    function UpdatePriceDiff($card)
    {
        $histories = PriceHistory::whereNull('deleted_at')->where('card_id', $card->id)->OrderBy('created_at', 'desc')->get();
        $days = [1,7,30];
        $now = Carbon::now();
        $diff_in_days = [];
        $price_diff = [];

        // 初期化
        foreach ($days as $day)
        {
            $diff_in_hours[$day] = 9999;
            $diff_at[$day]       = null;
            $price_diff[$day]    = null;
        }

        // 最も指定日に近いものを採用
        foreach ($histories as $history)
        {
            $diff = $now->diffInHours($history->created_at);
            foreach ($days as $day)
            {
                $hours = $day*24;
                if (abs($diff - $hours) < $diff_in_hours[$day])
                {
                    $diff_in_hours[$day]    = abs($diff - $hours);
                    $diff_at[$day]          = $history->created_at;
                    $price_diff[$day]       = $history->price;
                }
            }
        }

        // 結果格納
        if ($diff_at[1])
        {
            $card->price_prev_day_at    = $diff_at[1];
            $card->price_prev_week_at   = $diff_at[7];
            $card->price_prev_month_at  = $diff_at[30];
            $card->price_prev_day       = $price_diff[1];
            $card->price_prev_week      = $price_diff[7];
            $card->price_prev_month     = $price_diff[30];
            $card->d_price_prev_day     = $card->price - $card->price_prev_day;
            $card->d_price_prev_week    = $card->price - $card->price_prev_week;
            $card->d_price_prev_month   = $card->price - $card->price_prev_month;
            $card->update();
        }
    }

    // 前日比などの更新
    public function post_prev(Request $request)
    {
        if ($request->key != 'fomw9t()YQQr;o3wWTWIWo82;rwaeto3ata;ohgr/r)')
            abort(404);

        Log::debug('UpdatePriceDiff()');
        $cards = Card::whereNull('deleted_at')->get();
        foreach ($cards as $card)
            $this->UpdatePriceDiff($card);

        abort(500);
    }
}
