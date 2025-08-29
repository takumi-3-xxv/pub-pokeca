<?php
    $title = "買取店舗マップ";
?>
<x-app-layout>
    <link rel="stylesheet" href="{{ asset('/css/style_map.css').'?'.date('ymdHi',filemtime(public_path('/css/style_map.css'))) }}">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $title }}
        </h2>
    </x-slot>
	<div class="main">
		<div class="content pt-12 pb-12">
        <div id="online-area">
            <a href="javascript:ShowShop('online')">
                <div id="online">
                    <p>オンライン買取</p>
                </div>
            </a>
        </div>
        <div id="japan-map" class="clearfix">

            <div id="hokkaido-touhoku" class="clearfix">
                <p class="area-title">北海道・東北</p>
                <div class="area">
                    <a href="javascript:ShowShop('hokkaido')">
                        <div id="hokkaido">
                            <p>北海道</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('aomori')">
                        <div id="aomori">
                            <p>青森</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('akita')">
                        <div id="akita">
                            <p>秋田</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('iwate')">
                        <div id="iwate">
                            <p>岩手</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('yamagata')">
                        <div id="yamagata">
                            <p>山形</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('miyagi')">
                        <div id="miyagi">
                            <p>宮城</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('fukushima')">
                        <div id="fukushima">
                            <p>福島</p>
                        </div>
                    </a>
                </div>
            </div>

            <div id="kantou">
                <p class="area-title">関東</p>
                <div class="area">
                    <a href="javascript:ShowShop('gunma')">
                        <div id="gunma">
                            <p>群馬</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('tochigi')">
                        <div id="tochigi">
                            <p>栃木</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('ibaraki')">
                        <div id="ibaraki">
                            <p>茨城</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('saitama')">
                        <div id="saitama">
                            <p>埼玉</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('chiba')">
                        <div id="chiba">
                            <p>千葉</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('tokyo')">
                        <div id="tokyo">
                            <p>東京</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('kanagawa')">
                        <div id="kanagawa">
                            <p>神奈川</p>
                        </div>
                    </a>
                </div>
            </div>

            <div id="tyubu" class="clearfix">
                <p class="area-title">中部</p>
                <div class="area">
                    <a href="javascript:ShowShop('nigata')">
                        <div id="nigata">
                            <p>新潟</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('toyama')">
                        <div id="toyama">
                            <p>富山</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('ishikawa')">
                        <div id="ishikawa">
                            <p>石川</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('fukui')">
                        <div id="fukui">
                            <p>福井</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('nagano')">
                        <div id="nagano">
                            <p>長野</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('gifu')">
                        <div id="gifu">
                            <p>岐阜</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('yamanashi')">
                        <div id="yamanashi">
                            <p>山梨</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('aichi')">
                        <div id="aichi">
                            <p>愛知</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('shizuoka')">
                        <div id="shizuoka">
                            <p>静岡</p>
                        </div>
                    </a>
                </div>
            </div>

            <div id="kinki" class="clearfix">
                <p class="area-title">近畿</p>
                <div class="area">
                    <a href="javascript:ShowShop('kyoto')">
                        <div id="kyoto">
                            <p>京都</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('shiga')">
                        <div id="shiga">
                            <p>滋賀</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('osaka')">
                        <div id="osaka">
                            <p>大阪</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('nara')">
                        <div id="nara">
                            <p>奈良</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('mie')">
                        <div id="mie">
                            <p>三重</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('wakayama')">
                        <div id="wakayama">
                            <p>和歌山</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('hyougo')">
                        <div id="hyougo">
                            <p>兵庫</p>
                        </div>
                    </a>
                </div>
            </div>

            <div id="tyugoku" class="clearfix">
                <p class="area-title">中国</p>
                <div class="area">
                    <a href="javascript:ShowShop('tottori')">
                        <div id="tottori">
                            <p>鳥取</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('okayama')">
                        <div id="okayama">
                            <p>岡山</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('shimane')">
                        <div id="shimane">
                            <p>島根</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('hiroshima')">
                        <div id="hiroshima">
                            <p>広島</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('yamaguchi')">
                        <div id="yamaguchi">
                            <p>山口</p>
                        </div>
                    </a>
                </div>
            </div>

            <div id="shikoku" class="clearfix">
                <p class="area-title">四国</p>
                <div class="area">
                    <a href="javascript:ShowShop('kagawa')">
                        <div id="kagawa">
                            <p>香川</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('ehime')">
                        <div id="ehime">
                            <p>愛媛</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('tokushima')">
                        <div id="tokushima">
                            <p>徳島</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('kouchi')">
                        <div id="kouchi">
                            <p>高知</p>
                        </div>
                    </a>
                </div>
            </div>

            <div id="kyusyu" class="clearfix">
                <p class="area-title">九州・沖縄</p>
                <div class="area">
                    <a href="javascript:ShowShop('fukuoka')">
                        <div id="fukuoka">
                            <p>福岡</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('saga')">
                        <div id="saga">
                            <p>佐賀</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('nagasaki')">
                        <div id="nagasaki">
                            <p>長崎</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('oita')">
                        <div id="oita">
                            <p>大分</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('kumamoto')">
                        <div id="kumamoto">
                            <p>熊本</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('miyazaki')">
                        <div id="miyazaki">
                            <p>宮崎</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('kagoshima')">
                        <div id="kagoshima">
                            <p>鹿児島</p>
                        </div>
                    </a>
                    <a href="javascript:ShowShop('okinawa')">
                        <div id="okinawa">
                            <p>沖縄</p>
                        </div>
                    </a>
                </div>
            </div>

            </div> <!-- japan-map -->
        </div>
    </div>

    <script>
        let g_prefecture = "";
        function ShowShop(prefecture)
        {
            // ショップを表示する
            let shops = document.getElementsByClassName('shop-' + prefecture);
            g_prefecture = prefecture;
            for (let i=0; i<shops.length; i++)
                shops[i].style.display = "block";
            if (shops.length == 0)
                document.getElementById('shop-not-found').style.display = "block";

            let checkbox = document.getElementById('sample-popup-switch');
            checkbox.checked = true;
            return false;
        }

        function CloseShop()
        {
            // ショップを消す
            let shops = document.getElementsByClassName('shop-' + g_prefecture);
            for (let i=0; i<shops.length; i++)
                shops[i].style.display = "none";
            document.getElementById('shop-not-found').style.display = "none";

            let checkbox = document.getElementById('sample-popup-switch');
            checkbox.checked = false;
            return false;
        }
    </script>
    <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
    <style>
        #sample-popup-switch {
            /* チェックボックスを非表示 */
            display: none;
        }
        .sample-popup-background {
            /* 画面全体を暗くする透過背景 */
            position: fixed;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,.5);
            top: 0;
            left: 0;
            z-index: 1000;
            display: none;
        }
        .sample-popup-box {
            display: none;
        }
        .sample-popup-content-border {
            /* ポップアップ本体 */
            padding: 16px;
            padding-top: 0px;
            position: fixed;
            min-width: 800px;
            max-height: 70%;
            z-index: 1100;
            background: #fff;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            overflow-y:auto;
        }
        .sample-popup-content {
            /* ポップアップ本体 */
            padding: 16px;
        }
        .sample-popup-close {
            /* ポップアップ内の閉じるボタン */
            position: relative;
            display: inline-block;
            height: 90%;
            background: #09f;
            color: #fff;
            padding: 0 1em;
            margin-top: 16px;
            border-radius: 4px;
            cursor: pointer;
            left: 50%;
            transform: translateX(-50%);
        }
        #sample-popup-switch:checked ~ .sample-popup-background, #sample-popup-switch:checked ~ .sample-popup-box {
            /* ポップアップ･透過背景を有効化 */
            display: block;
        }
        @media screen and (max-width: 900px) {
            .sample-popup-content-border {
                min-width: 90%;
        }
        @media screen and (max-width: 700px) {
            .sample-popup-content-border {
                width: 100%;
        }
    </style>

    <div class="sample-popup-window">
        <input type="checkbox" id="sample-popup-switch" />
        <div class="sample-popup-background" onclick="javascript:CloseShop()"></div>
        <div class="sample-popup-box">
            <div class="sample-popup-content-border">
                <div class="sample-popup-content flex justify-center">
                    <div>
                        <div id="shop-not-found" class="mt-3 hidden">
                            該当のショップはありませんでした。                            
                        </div>
                        @foreach ($shops as $shop)
                        <div class="shop-{{ $shop->prefecture->name_en }} my-3 hidden">
                            @if ($shop->url_shop)
                            <a href="{{ $shop->url_shop }}">
                            @endif
                            <div class="text-lg font-bold">{{ $shop->name }}</div>
                            @if ($shop->url_shop)
                            </a>
                            @endif
                            <div class="ml-3 flex items-center">
                                @if ($shop->zip_code)
                                    <span class="text-sm">〒{{ $shop->zip_code }}</span>
                                @endif
                                <span class="ml-3">{{ $shop->address }}</span>
                            </div>
                            @if ($shop->url_sns)
                            <div class="ml-3 text-sm">
                                <a href="{{ $shop->url_sns }}" class="flex border-spacing-1 rounded-lg px-3 py-1 text-xs"><div class="flex items-center"><img height="12" width="12" class="block my-auto mr-1" src="{{ url('images/x-logo-black.png') }}"></div>@<?php echo(str_replace('https://twitter.com/', '', $shop->url_sns)); ?></a>
                            </div>
                            @endif
                        </div>
                        @endforeach
                        <div>
                            <div class="sample-popup-close" onclick="javascript:CloseShop()">閉じる</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
