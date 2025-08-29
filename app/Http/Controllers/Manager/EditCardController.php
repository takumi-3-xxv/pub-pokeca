<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Card;

class EditCardController extends Controller
{
    //
    public function store(Request $request)
    {
        $card = Card::whereNull('deleted_at')->FindOrFail($request->card_id);

        // カード名/商品名の変更
        if ($request->has('name'))
        {
            if ($request->name != $card->name)
            {
                if ($card->org_name == null)
                    $card->org_name = $card->name;
                $card->name = $request->name;
                $card->update();
            }
        }

        // カード名/商品名（検索用）の変更
        if ($request->has('name_for_search'))
        {
            if ($request->name_for_search != $card->card->GetNameForSearch())
            {
                $card->name_for_search = $request->name_for_search;
                $card->update();
            }
            else if ($card->name_for_search == '')
            {
                $card->name_for_search = null;
                $card->update();
            }
        }

        // 分類の変更
        if ($request->has('category_id'))
        {
            if ($request->category_id != $card->category_id)
            {
                if ($card->org_category_id == null)
                    $card->org_category_id = $card->category_id;
                $card->category_id = $request->category_id;
                $card->update();
            }            
        }

        // 画像の変更
        if ($request->has('img_file'))
        {
            if ($request->file('img_file'))
            {
                $request->validate([
                    'img_file' => 'max:'.(string)(1024*config('filesystems.max_file_size_mb')).'|mimes:jpg',
                ]);
                // ファイルの保存とパスの取得
                $card->ImgFile = $card->id . '_.jpg';
                $request->file('img_file')->storeAs('public/images/cards', $card->ImgFile);

                $card->img_edited = true;
                $card->update();
            }
        }

        return redirect(url()->previous());
    }
}
