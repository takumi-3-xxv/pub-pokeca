<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Card;
use Illuminate\Support\Facades\Log;

class FavoriteController extends Controller
{
    //
    public function index(Request $request)
    {
        $cond = ['showcounts' => 30];
        $page = $request->has('page')? ($request->page-1) : 0;
        $favorites = Favorite::whereNull('deleted_at')->where('user_id', $request->user()->id)->paginate($cond['showcounts']);
        $cards = null;
        $last_update = null;
        $category = 'favorites';

        return view('cards.index', compact('cards', 'favorites', 'cond', 'page', 'category', 'last_update', 'request'));
    }

    //
    public function store(Request $request)
    {
        // Favoriteテーブル更新
        $favorite = Favorite::whereNull('deleted_at')->where('user_id', $request->user()->id)->where('card_id', $request->card_id)->first();
        if ($favorite)
        {
            $favorite->delete();
        }
        else
        {
            $favorite = Favorite::create([
                'user_id'   => $request->user()->id,
                'card_id'   => $request->card_id,
            ]);
        }

        // Cardテーブルのn_favorites更新
        $n_favorites = Favorite::whereNull('deleted_at')->where('card_id', $request->card_id)->count();
        $card = Card::whereNull('deleted_at')->FindOrFail($request->card_id);
        $card->n_favorites = $n_favorites;
        $card->update();

        return redirect($request->return_url);
    }

    // JavaScript用API
    public function store_js(Request $request)
    {
        log::debug('ee');

        // Favoriteテーブル更新
        $favorite = Favorite::whereNull('deleted_at')->where('user_id', $request->user()->id)->where('card_id', $request->card_id)->first();
        if ($favorite)
        {
            $favorite->delete();
        }
        else
        {
            $favorite = Favorite::create([
                'user_id'   => $request->user()->id,
                'card_id'   => $request->card_id,
            ]);
        }

        // Cardテーブルのn_favorites更新
        $n_favorites = Favorite::whereNull('deleted_at')->where('card_id', $request->card_id)->count();
        $card = Card::whereNull('deleted_at')->FindOrFail($request->card_id);
        $card->n_favorites = $n_favorites;
        $card->update();

        // 編集結果を確認
        $favorite = Favorite::whereNull('deleted_at')->where('user_id', $request->user()->id)->where('card_id', $request->card_id)->first();
        $response = [
            'favorite' =>   $favorite? '1' : '0',
        ];

        log::debug('res:'.$response['favorite']);

        return json_encode($response);
    }
}
