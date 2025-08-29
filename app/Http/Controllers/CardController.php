<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Card;
use App\Models\Pack;
use App\Models\Category;
use App\Models\PriceHistory;
use App\Models\Favorite;
use App\Models\Rarity;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CardController extends Controller
{
    private function GetCond(Request $request, $product_name = 'カード', $cond_name = 'card_cond')
    {

        // セッションがないとき
        if ($request->session()->has($cond_name) == false)
        {
            $request->session()->put($cond_name ,[]);
        }

        // リセットしたとき（showcounts以外をリセット）
        if ($request->has('reset'))
        {
            $cond = $request->session()->get($cond_name);
            $request->session()->put($cond_name ,[
                'showcounts'        => $cond['showcounts']?? 30,
            ]);
//            $cond = $request->session()->get($cond_name);
//            $cond['log_category_id'] = 0;
//            $request->session()->put($cond_name , $cond);
        }
    
        // セッションに値を設定
        if ($request->has('sort'))
        {
            $request->session()->put($cond_name ,[
                'sort'          => $request->sort,
                'pack'          => $request->pack,
                'showcounts'    => $request->showcounts?? $cond['showcounts'],
                'key_name'      => $request->key_name,
                'key_model'     => $request->key_model,
                'price_low'     => $request->price_low,
                'price_high'    => $request->price_high,
            ]);
        }
        else
        {
            $cond = $request->session()->get($cond_name);
            $request->session()->put($cond_name ,[
                'sort'              => $cond['sort']?? 'price_high',
                'pack'              => $cond['pack']?? '0',
                'showcounts'        => $cond['showcounts']?? 30,
                'key_name'          => $cond['key_name']?? $product_name . '名で検索',
                'key_model'         => $cond['key_model']?? '型番で検索',
                'price_low'         => $cond['price_low']?? '最低価格',
                'price_high'        => $cond['price_high']?? '最高価格',
            ]);
        }

        $cond = $request->session()->get($cond_name);

        return $cond;
    }

    // 商品検索に条件設定
    private function GetProductsByCond($cards, $cond, $category)
    {

        // 検索条件
        if (!str_contains($cond['key_name'], '名で検索'))
            $cards = $cards->where('name', 'LIKE', '%'.$cond['key_name'].'%');

        if ($category == 'card')
        {
            if ($cond['pack'])
                $cards = $cards->where('pack_id', $cond['pack']);
    
            $key_model = $cond['key_model'];
            if ($cond['key_model'] && ($cond['key_model'] != '型番で検索'))
                $cards = $cards->whereHas('model_number', function ($q) use ($key_model)
                    {
                        $q->where('name', 'LIKE', '%'.$key_model.'%');
                    });
        }
        
        // 価格帯
        if ($cond['price_low'] && ($cond['price_low'] != '最低価格'))
            $cards = $cards->where('price', '>=', $cond['price_low']);
        if ($cond['price_high'] && ($cond['price_high'] != '最高価格'))
            $cards = $cards->where('price', '<=', $cond['price_high']);

        // ソート
        if ($cond['sort'] == 'price_high')
            $cards = $cards->OrderBy('price', 'desc');
        if ($cond['sort'] == 'price_prev_day_high')
            $cards = $cards->OrderBy('d_price_prev_day', 'desc');
        if ($cond['sort'] == 'price_prev_week_high')
            $cards = $cards->OrderBy('d_price_prev_week', 'desc');
        if ($cond['sort'] == 'price_prev_month_high')
            $cards = $cards->OrderBy('d_price_prev_month', 'desc');
        if ($cond['sort'] == 'price_prev_day_low')
            $cards = $cards->OrderBy('d_price_prev_day', 'asc');
        if ($cond['sort'] == 'price_prev_week_low')
            $cards = $cards->OrderBy('d_price_prev_week', 'asc');
        if ($cond['sort'] == 'price_prev_month_low')
            $cards = $cards->OrderBy('d_price_prev_month', 'asc');
        if ($cond['sort'] == 'attention_high')
            $cards = $cards->OrderBy('n_favorites', 'desc');

        if ($cond['sort'] == 'img_aspect_ratio_high')
            $cards = $cards->OrderBy('ImgAspectRatio', 'desc');
        if ($cond['sort'] == 'img_aspect_ratio_low')
            $cards = $cards->OrderBy('ImgAspectRatio', 'asc');

        return $cards;
    }

    // 商品検索に条件設定
    private function GetCardsForFree($cards, $cond)
    {
        $key_pack = 'SV';
        $cond['price_high'] = 600;

        // 検索条件
        if (!str_contains($cond['key_name'], '名で検索'))
            $cards = $cards->where('name', 'LIKE', '%'.$cond['key_name'].'%');

        $cards = $cards->whereHas('pack', function ($q) use ($key_pack)
            {
                $q->where('name', 'LIKE', $key_pack.'%');
            });

        $cards = $cards->whereHas('rarity', function ($q)
            {
                $q->where('name', 'SR')
                ->orWhere('name', 'UR')
                ->orWhere('name', 'HR')
                ->orWhere('name', 'SSR');
            });
        
        $key_model = $cond['key_model'];
        if ($cond['key_model'] && ($cond['key_model'] != '型番で検索'))
            $cards = $cards->whereHas('model_number', function ($q) use ($key_model)
                {
                    $q->where('name', 'LIKE', '%'.$key_model.'%');
                });

        // 価格帯
        if ($cond['price_low'] && ($cond['price_low'] != '最低価格'))
            $cards = $cards->where('price', '>=', $cond['price_low']);
        if ($cond['price_high'] && ($cond['price_high'] != '最高価格'))
            $cards = $cards->where('price', '<=', $cond['price_high']);

        // ソート
        if ($cond['sort'] == 'price_high')
            $cards = $cards->OrderBy('price', 'desc');
        if ($cond['sort'] == 'price_prev_day_high')
            $cards = $cards->OrderBy('d_price_prev_day', 'desc');
        if ($cond['sort'] == 'price_prev_week_high')
            $cards = $cards->OrderBy('d_price_prev_week', 'desc');
        if ($cond['sort'] == 'price_prev_month_high')
            $cards = $cards->OrderBy('d_price_prev_month', 'desc');
        if ($cond['sort'] == 'price_prev_day_low')
            $cards = $cards->OrderBy('d_price_prev_day', 'asc');
        if ($cond['sort'] == 'price_prev_week_low')
            $cards = $cards->OrderBy('d_price_prev_week', 'asc');
        if ($cond['sort'] == 'price_prev_month_low')
            $cards = $cards->OrderBy('d_price_prev_month', 'asc');
        if ($cond['sort'] == 'attention_high')
            $cards = $cards->OrderBy('n_favorites', 'desc');

        if ($cond['sort'] == 'img_aspect_ratio_high')
            $cards = $cards->OrderBy('ImgAspectRatio', 'desc');
        if ($cond['sort'] == 'img_aspect_ratio_low')
            $cards = $cards->OrderBy('ImgAspectRatio', 'asc');

        return $cards;
    }

    // トップページ
    public function top(Request $request)
    {
        $cond = $this->GetCond($request, 'カード', 'card_cond');
        $top_cnt = 15;

        $category_id = Category::whereNull('deleted_at')->where('name', 'card')->first()->id;

        // 週間価格高騰ランキング
        $cards_d_price_high = Card::whereNull('deleted_at')->where('category_id', $category_id)->where('d_price_prev_week', '>=', 0)->OrderBy('d_price_prev_week', 'desc')->take($top_cnt)->get();

        // 週間価格下落ランキング
        $cards_d_price_low = Card::whereNull('deleted_at')->where('category_id', $category_id)->where('d_price_prev_week', '<=', 0)->OrderBy('d_price_prev_week', 'asc')->take($top_cnt)->get();

        // 注目カードランキング
        $cards_attention = Card::whereNull('deleted_at')->where('category_id', $category_id)->OrderBy('n_favorites', 'desc')->take($top_cnt)->get();

        return view('cards.top.index', compact('cards_d_price_high', 'cards_d_price_low', 'cards_attention', 'cond'));
    }

    // カード一覧ページ
    public function index_free(Request $request)
    {
        log::debug('card_free.index');

        $category = 'card_free';
        $cond = $this->GetCond($request, 'カード', 'card_cond');

        // カテゴリが「カード」のCardリストを取得
        $category_id = Category::whereNull('deleted_at')->where('name', 'card')->first()->id;
        $cards = Card::whereNull('deleted_at')->where('category_id', $category_id);

        // 条件設定
        $cards = $this->GetCardsForFree($cards, $cond);

        // ページネーション
        $cards = $cards->paginate($cond['showcounts']);
        $page = $request->has('page')? ($request->page-1) : 0;

        // 最終更新日
        $last_update = $cards->count()? (new Carbon($cards->sortByDesc('updated_at')->first()->updated_at))->format('Y-m-d H:i') : '';

        $packs = Pack::whereNull('deleted_at')->OrderBy('id', 'desc')->get();

        return view('cards.index', compact('cards', 'packs', 'cond', 'page', 'category', 'last_update', 'request'));
    }

    // カード一覧ページ
    public function index(Request $request)
    {
        log::debug('card.index');

        $category = 'card';
        $cond = $this->GetCond($request, 'カード', 'card_cond');

        // カテゴリが「カード」のCardリストを取得
        $category_id = Category::whereNull('deleted_at')->where('name', 'card')->first()->id;
        $cards = Card::whereNull('deleted_at')->where('category_id', $category_id);

        // 条件設定
        $cards = $this->GetProductsByCond($cards, $cond, $category);

        // ページネーション
        $cards = $cards->paginate($cond['showcounts']);
        $page = $request->has('page')? ($request->page-1) : 0;

        // 最終更新日
        $last_update = $cards->count()? (new Carbon($cards->sortByDesc('updated_at')->first()->updated_at))->format('Y-m-d H:i') : '';

        $packs = Pack::whereNull('deleted_at')->OrderBy('id', 'desc')->get();

        return view('cards.index', compact('cards', 'packs', 'cond', 'page', 'category', 'last_update', 'request'));
    }

    // サプライ一覧ページ
    public function index2(Request $request)
    {
        log::debug('card.index2');

        $category = 'supply';
        $cond = $this->GetCond($request, '商品', 'card2_cond');

        /*
        // カテゴリが「サプライ・パック」のCardリストを取得
        $cards = Card::whereNull('deleted_at')->where(function($query) {
            $category_id1 = Category::whereNull('deleted_at')->where('name', 'supply')->first()->id;
            $category_id2 = Category::whereNull('deleted_at')->where('name', 'pack')->first()->id;
            $query->where('category_id', $category_id1)
                ->orWhere('category_id', $category_id2);
            });
            */

        // カテゴリが「サプライ」のCardリストを取得
        $category_id = Category::whereNull('deleted_at')->where('name', 'supply')->first()->id;
        $cards = Card::whereNull('deleted_at')->where('category_id', $category_id);

        // 条件設定
        $cards = $this->GetProductsByCond($cards, $cond, $category);

        // ページネーション
        $cards = $cards->paginate($cond['showcounts']);
        $page = $request->has('page')? ($request->page-1) : 0;

        // 最終更新日
        $last_update = $cards->count()? (new Carbon($cards->sortByDesc('updated_at')->first()->updated_at))->format('Y-m-d H:i') : '';

        return view('cards.index', compact('cards', 'cond', 'page', 'category', 'last_update', 'request'));
    }

    // パック一覧ページ
    public function index3(Request $request)
    {
        log::debug('card.index3');

        $category = 'pack';
        $cond = $this->GetCond($request, '商品', 'card3_cond');

        /*
        // カテゴリが「サプライ・パック」のCardリストを取得
        $cards = Card::whereNull('deleted_at')->where(function($query) {
            $category_id1 = Category::whereNull('deleted_at')->where('name', 'supply')->first()->id;
            $category_id2 = Category::whereNull('deleted_at')->where('name', 'pack')->first()->id;
            $query->where('category_id', $category_id1)
                ->orWhere('category_id', $category_id2);
            });
            */

        // カテゴリが「パック」のCardリストを取得
        $category_id = Category::whereNull('deleted_at')->where('name', 'pack')->first()->id;
        $cards = Card::whereNull('deleted_at')->where('category_id', $category_id);

        // 条件設定
        $cards = $this->GetProductsByCond($cards, $cond, $category);

        // ページネーション
        $cards = $cards->paginate($cond['showcounts']);
        $page = $request->has('page')? ($request->page-1) : 0;

        // 最終更新日
        $last_update = $cards->count()? (new Carbon($cards->sortByDesc('updated_at')->first()->updated_at))->format('Y-m-d H:i') : '';

        return view('cards.index', compact('cards', 'cond', 'page', 'category', 'last_update', 'request'));
    }

    // 最新弾一覧ページ
    public function index4(Request $request)
    {
        log::debug('card.index4');

        $category = 'new';
        $cond = $this->GetCond($request, '商品', 'card4_cond');

        /*
        // カテゴリが「サプライ・パック」のCardリストを取得
        $cards = Card::whereNull('deleted_at')->where(function($query) {
            $category_id1 = Category::whereNull('deleted_at')->where('name', 'supply')->first()->id;
            $category_id2 = Category::whereNull('deleted_at')->where('name', 'pack')->first()->id;
            $query->where('category_id', $category_id1)
                ->orWhere('category_id', $category_id2);
            });
            */

        // カテゴリが「最新弾」のCardリストを取得
        $category_id = Category::whereNull('deleted_at')->where('name', 'new')->first()->id;
        $cards = Card::whereNull('deleted_at')->where('category_id', $category_id);

        // 条件設定
        $cards = $this->GetProductsByCond($cards, $cond, $category);

        // ページネーション
        $cards = $cards->paginate($cond['showcounts']);
        $page = $request->has('page')? ($request->page-1) : 0;

        // 最終更新日
        $last_update = $cards->count()? (new Carbon($cards->sortByDesc('updated_at')->first()->updated_at))->format('Y-m-d H:i') : '';

        return view('cards.index', compact('cards', 'cond', 'page', 'category', 'last_update', 'request'));
    }

    // 個別詳細ページ
    public function detail(Request $request)
    {
        $card = Card::whereNull('deleted_at')->FindOrFail($request->card_id);
        $favorite_flag = Favorite::whereNull('deleted_at')->where('user_id', $request->user()->id)->where('card_id', $card->id)->count();
        $histories = PriceHistory::whereNull('deleted_at')->where('card_id', $card->id)->get();
        $categories = Category::whereNull('deleted_at')->get();

        return view('cards.detail', compact('card', 'histories', 'categories', 'favorite_flag'));
    }
}
