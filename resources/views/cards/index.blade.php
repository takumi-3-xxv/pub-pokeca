<?php
    $showcounts = [20,30,50,100,200];
    $sorts_value = ['price_high', 'price_prev_day_high', 'price_prev_week_high', 'price_prev_month_high', 'price_prev_day_low', 'price_prev_week_low', 'price_prev_month_low', 'attention_high'];
    $sorts_text =  ['買取価格が高い順', '前日比買取価格が高い順', '前週比買取価格が高い順', '前月比買取価格が高い順', '前日比買取価格が低い順', '前週比買取価格が低い順', '前月比買取価格が低い順', '注目度の高い順'];
    if (Auth::user() && Auth::user()->manager && session('manager_mode'))
    {
        array_push($sorts_value, 'img_aspect_ratio_high', 'img_aspect_ratio_low');
        array_push($sorts_text, '画像アスペクト比の高い順', '画像アスペクト比の低い順');
    }

    $product_name = (substr($category, 0, 4) == 'card')? 'カード' : '商品';
    $url_post = ($category == 'card_free')? route('card_free.index') : (($category == 'card')? route('card.index') : ((($category == 'supply')? route('card.index2') : (($category == 'new')? route('card.index4') : route('card.index3')))));

    // タイトル
    $title = ($category == 'card_free')? 'チュートリアルクエスト対象カード' : (($category == 'card')? 'カード買取価格表' : (($category == 'supply')? 'サプライ買取価格表' : (($category == 'pack')? 'パック買取価格表' : (($category == 'new')? '最新弾 買取価格表' : 'いいね！一覧'))));
    /*
    if ($request->has('reset') && $request->reset)
    {
        if ($request->has('sort'))
        {
            if ($request->sort == 'price_prev_week_high')
                $title = '週間価格高騰ランキング';
            if ($request->sort == 'price_prev_week_low')
                $title = '週間価格下落ランキング';
            if ($request->sort == 'attention_high')
                $title = '注目カードランキング';
        }
    }
    */
    if ($request->has('sort'))
    {
        $product_name2 = ($category == 'new')? '最新弾' : ((substr($category, 0, 4) == 'card')? 'カード' : (($category == 'supply')? 'サプライ' : 'パック'));
        if ($request->sort == 'price_prev_day_high')
            $title = "当日価格高騰ランキング（{$product_name2}）";
        if ($request->sort == 'price_prev_day_low')
            $title = "当日価格下落ランキング（{$product_name2}）";
        if ($request->sort == 'price_prev_week_high')
            $title = "週間価格高騰ランキング（{$product_name2}）";
        if ($request->sort == 'price_prev_week_low')
            $title = "週間価格下落ランキング（{$product_name2}）";
        if ($request->sort == 'price_prev_month_high')
            $title = "月間価格高騰ランキング（{$product_name2}）";
        if ($request->sort == 'price_prev_month_low')
            $title = "月間価格下落ランキング（{$product_name2}）";
        if ($request->sort == 'attention_high')
            $title = "注目カードランキング（{$product_name2}）";
    }

    // 絞り込み検索
    $search_msg = '';
    if ($category != 'favorites')
    {
        if ($cond['key_name'] && (!str_contains($cond['key_name'], 'で検索')))
        {
            $search_msg .= "　 {$product_name}名：\"{$cond['key_name']}\" ";
        }
        if ($category == 'card_free')
            if ($cond['pack'] && (!str_contains($cond['pack'], 'パックを選択')))
            {
                $search_msg .= '　 パック名：' . "\"{$cond['pack']}\" ";
            }
        if ($cond['key_model'] && (!str_contains($cond['key_model'], '型番で検索')))
        {
            $search_msg .= "　 型番：\"{$cond['key_model']}\" ";
        }
        if ($cond['price_low'] && (!str_contains($cond['price_low'], '最低価格')))
        {
            $search_msg .= "　 最低価格：¥" . number_format($cond['price_low']) . " ";
        }
        if ($category == 'card_free')
            if ($cond['price_high'] && (!str_contains($cond['price_high'], '最高価格')))
            {
                $search_msg .= "　 最高価格：¥" . number_format($cond['price_high']) . " ";
            }
        if ($search_msg)
            $search_msg = ltrim($search_msg, "　");
    }
?>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 text-sm">

            <!-- 検索ボックス -->
            @if ($category != 'favorites')
                <div class="hidden md:block">
                    <form method="get" action="{{ $url_post }}" onsubmit="return TextFormClear()">
                        <div class="mx-auto flex items-center xl:justify-center space-x-2">
                            <input class="text-sm" type="text" id="key_name" name="key_name" value="{{ $cond['key_name']? $cond['key_name'] : $product_name.'名で検索' }}" onfocus="TextFormControl(this, '{{ $product_name }}名で検索', 1)" onfocusout="TextFormControl(this, '{{ $product_name }}名で検索', 0)">

                            @if ($category == 'card')
                            <!--
                                <select class="text-sm" name="pack" onchange="submit(this.form)">
                                    <option class="text-sm" value="0">（パックを選択）</option>
                                    @foreach ($packs as $pack)
                                        <option class="text-sm" value="{{ $pack->id }}" {{ ($pack->id == $cond['pack'])? 'selected' : '' }}>{{ $pack->name }}</option>
                                    @endforeach
                                </select>
                            -->
                                <input class="text-sm w-32" type="text" id="key_model" name="key_model" value="{{ $cond['key_model']? $cond['key_model'] : '型番で検索' }}" onfocus="TextFormControl(this, '型番で検索', 1)" onfocusout="TextFormControl(this, '型番で検索', 0)">
                            @endif

                            <input class="text-sm w-24 hidden xl:block" type="text" id="price_low" name="price_low" value="{{ $cond['price_low']? $cond['price_low'] : '最低価格' }}" onfocus="TextFormControl(this, '最低価格', 1)" onfocusout="TextFormControl(this, '最低価格', 0)">
                            <input class="text-sm w-24" type="text" id="price_high" name="price_high" value="{{ $cond['price_high']? $cond['price_high'] : '最高価格' }}" onfocus="TextFormControl(this, '最高価格', 1)" onfocusout="TextFormControl(this, '最高価格', 0)">

                            <select class="text-sm" name="sort" onchange="TextFormClear();submit(this.form)">
                                @for ($i=0; $i<count($sorts_value); $i++)
                                    <option class="text-sm" value="{{ $sorts_value[$i] }}" {{ ($sorts_value[$i] == $cond['sort'])? 'selected' : '' }}>{{ $sorts_text[$i] }}</option>
                                @endfor
                            </select>
                            <select class="text-sm" name="showcounts" onchange="TextFormClear();submit(this.form)">
                                @foreach ($showcounts as $showcount)
                                <option class="text-sm" value="{{ $showcount }}" {{ ($showcount == $cond['showcounts'])? 'selected' : '' }}>{{ $showcount }}件表示</option>
                                @endforeach
                            </select>
                            <div class="flex items-center gap-4 ml-4 mr-4">
                                <x-primary-button class="ml-2 whitespace-nowrap">検索</x-primary-button>
                                <a href="{{ $url_post }}?reset=1" class="text-gray-600 inline-block whitespace-nowrap">リセット</a>
                            </div>
                            <script>
                                function TextFormClear()
                                {
                                    return true;
                                    let el1 = document.getElementById("key_name");
                                    if (el1.getAttribute('value') == '{{ $product_name }}名で検索')
                                        el1.setAttribute('value', '');
                                    let el2 = document.getElementById("key_model");
                                    if (el2 && (el2.getAttribute('value') == '型番で検索'))
                                        el2.setAttribute('value', '');
                                    return true;
                                }
                                function TextFormControl(item, def_text, focus)
                                {
                                    if (focus)
                                    {
                                        if (item.value == def_text)
                                            item.value = "";
                                    }
                                    else
                                    {
                                        if (item.value == "")
                                            item.value = def_text;
                                    }
                                }
                            </script>
                        </div>
                    </form>
                </div>
                <div class="mx-auto md:hidden">
                    <div class="mx-auto">
                        <form id="search-form" class="flex items-center xl:justify-center space-x-2" method="get" action="{{ $url_post }}" onsubmit="return TextFormClear()">
                        </form>
                        <div class="mx-auto flex items-center justify-center">
                            <input form="search-form" class="text-sm" type="text" id="key_name" name="key_name" value="{{ $cond['key_name']? $cond['key_name'] : $product_name.'名で検索' }}" onfocus="TextFormControl(this, '{{ $product_name }}名で検索', 1)" onfocusout="TextFormControl(this, '{{ $product_name }}名で検索', 0)">

                            <div class="flex items-center gap-4">
                                <x-primary-button class="ml-2 whitespace-nowrap" form="search-form">検索</x-primary-button>
                                <label for="show_detail_search" class="text-gray-600 inline-block whitespace-nowrap" style="cursor:pointer">詳細検索</label>
                                <a href="{{ $url_post }}?reset=1" class="text-gray-600 inline-block whitespace-nowrap">リセット</a>
                            </div>
                        </div>
                        <input type="checkbox" id="show_detail_search" class="hidden">
                        <div id="detail_search" class="mx-auto mt-3 hidden">
                            <div class="">
                                <div class="flex items-center justify-center">
                                    @if ($category == 'card')
                                        <input form="search-form" class="text-sm w-32" type="text" id="key_model" name="key_model" value="{{ $cond['key_model']? $cond['key_model'] : '型番で検索' }}" onfocus="TextFormControl(this, '型番で検索', 1)" onfocusout="TextFormControl(this, '型番で検索', 0)">
                                    @endif

                                    <input form="search-form" class="text-sm w-24 ml-2" type="text" id="price_low" name="price_low" value="{{ $cond['price_low']? $cond['price_low'] : '最低価格' }}" onfocus="TextFormControl(this, '最低価格', 1)" onfocusout="TextFormControl(this, '最低価格', 0)">
                                    <input form="search-form" class="text-sm w-24 ml-2" type="text" id="price_high" name="price_high" value="{{ $cond['price_high']? $cond['price_high'] : '最高価格' }}" onfocus="TextFormControl(this, '最高価格', 1)" onfocusout="TextFormControl(this, '最高価格', 0)">
                                </div>
                                <div class="flex items-center justify-center mt-2">
                                    <select form="search-form" class="text-sm" name="sort" onchange="TextFormClear();submit(this.form)">
                                        @for ($i=0; $i<count($sorts_value); $i++)
                                            <option class="text-sm" value="{{ $sorts_value[$i] }}" {{ ($sorts_value[$i] == $cond['sort'])? 'selected' : '' }}>{{ $sorts_text[$i] }}</option>
                                        @endfor
                                    </select>
                                    <select form="search-form" class="ml-2 text-sm" name="showcounts" onchange="TextFormClear();submit(this.form)">
                                        @foreach ($showcounts as $showcount)
                                        <option class="text-sm" value="{{ $showcount }}" {{ ($showcount == $cond['showcounts'])? 'selected' : '' }}>{{ $showcount }}件表示</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        function DetailSearch()
                        {
                            let el = document.getElementById('detal_search');
                        }
                        function TextFormClear()
                        {
                            return true;
                            let el1 = document.getElementById("key_name");
                            if (el1.getAttribute('value') == '{{ $product_name }}名で検索')
                                el1.setAttribute('value', '');
                            let el2 = document.getElementById("key_model");
                            if (el2 && (el2.getAttribute('value') == '型番で検索'))
                                el2.setAttribute('value', '');
                            return true;
                        }
                        function TextFormControl(item, def_text, focus)
                        {
                            if (focus)
                            {
                                if (item.value == def_text)
                                    item.value = "";
                            }
                            else
                            {
                                if (item.value == "")
                                    item.value = def_text;
                            }
                        }
                    </script>
                </div>
            @endif
            
            <!-- 検索結果リスト -->
            <div class="mt-6 py-5 bg-white shadow-sm sm:rounded-lg">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    @if ($search_msg)
                        <div class="flex items-center">
                            <form method="GET" action="{{ $url_post }}">
                                <input type="hidden" name="reset" value="1">
                                ※絞り込み検索中（{{ $search_msg }}）　<x-primary-button class="ml-2 whitespace-nowrap">絞り込み解除</x-primary-button>
                            </form>
                        </div>
                    @endif
                    <div class="ml-4 my-0 mt-0 mb-0">
                        {{ ($cards? $cards : $favorites)->appends(request()->query())->links() }}
                    </div>
                    @include('cards.part')
                    <div class="ml-4 my-0 mt-0 mb-0">
                        {{ ($cards? $cards : $favorites)->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
