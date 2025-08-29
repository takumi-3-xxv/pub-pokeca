<?php
    use App\Models\Favorite;
    use Carbon\Carbon;
    $i = ($cond['showcounts']*$page);
?>
@if (($cards? $cards : $favorites)->count()>0)
<script>
    function PostFavorite(card_id)
    {
        // 1. PHP(Server-Side)に渡したいデータ
        const parameter = {
            card_id:  card_id,
        };

        const el0a = document.getElementById('favorite_' + card_id + '_0a');
        const el1a = document.getElementById('favorite_' + card_id + '_1a');
        const el0b = document.getElementById('favorite_' + card_id + '_0b');
        const el1b = document.getElementById('favorite_' + card_id + '_1b');
        
        let xhr = new XMLHttpRequest();
        xhr.open('POST', '<?php echo(route('favorites.store_js')) ?>', true);
        xhr.responseType = 'json'; //JSON形式で取得
        xhr.addEventListener('load', function(event) {
            if (xhr.response.favorite == '1')
            {
                el0a.style.display ="none";
                el1a.style.display ="flex";
                el0b.style.display ="none";
                el1b.style.display ="flex";
            }
            else
            {
                el1a.style.display ="none";
                el0a.style.display ="flex";
                el1b.style.display ="none";
                el0b.style.display ="flex";
            }
        });

        let fd = new FormData();
        fd.append("card_id", card_id);
        xhr.send(fd);
        
        return false;

    }
</script>
<div class="max-w-7xl hidden xl:block">
    @if ($last_update)
        <div class="text-xs flex justify-end mr-1 mb-1">最終更新日: {{ $last_update }}</div>
    @endif
    <table class="table-border text-sm m-0">
        <thead class="thead-dark">
            <tr>
                <th></th>
                <th nowrap>　　画像　　</th>
                <th nowrap>♡</th>
                <th nowrap>{{ $product_name }}名</th>
                @if (($category == 'card') || ($category == 'card_free') || ($category == 'new') || ($category == 'favorites'))
                    <th nowrap>パック</th>
                    <th nowrap>レアリティ</th>
                    <th nowrap>型番</th>
                @endif
                <th nowrap>買取価格</th>
                <th nowrap>前日比</th>
                <th nowrap>前週比</th>
                <th nowrap>前月比</th>
                <th nowrap>価格更新日</th>
                @if (Auth::user() && Auth::user()->manager && session('manager_mode'))
                    <th nowrap>画像横幅</th>
                    <th nowrap>画像縦幅</th>
                    <th nowrap>画像アスペクト比</th>
                @endif
                <th nowrap>検索</th>
            </tr>
        </thead>
        <tbody>
            @foreach (($cards? $cards : $favorites) as $item)
                <?php
                    $card = $cards? $item : $item->card;
                    $favorite_flag = Favorite::whereNull('deleted_at')->where('user_id', Auth::user()->id)->where('card_id', $card->id)->count();
                    $i++;
                    $add_str = $card->GetAddStrForSearch();
                    ?>
                <tr>
                    <td>{{ $i }}</td>
                    <td>
                        <a href="{{ route('card.detail').'?card_id='.$card->id }}"><img src="{{ url('/storage/images/cards') }}/{{ $card->ImgFile }}" WIDTH="100" class="mx-auto"></a>
                    </td>
                    <td>
                        @include('cards.detail.favorites', ['suffix' => 'b', 'size' => '20'])
                    </td>
                    <td><a href="{{ route('card.detail').'?card_id='.$card->id }}">{{ str_replace('(', ' (', $card->name) }}</a></td>
                    @if (($category == 'card') || ($category == 'card_free') || ($category == 'new') || ($category == 'favorites'))
                        <td nowrap>{{ $card->pack? $card->pack->name : '' }}</td>
                        <td nowrap>{{ $card->rarity? $card->rarity->name : '' }}</td>
                        <td>{{ $card->model_number? $card->model_number->name : '' }}</td>
                    @endif
                    <td nowrap>¥{{ number_format($card->price) }}</td>
                    <td nowrap>{{ ($card->price > $card->price_prev_day)? '+':'' }}¥{{ number_format($card->price - $card->price_prev_day) }}</td>
                    <td nowrap>{{ ($card->price > $card->price_prev_week)? '+':'' }}¥{{ number_format($card->price - $card->price_prev_week) }}</td>
                    <td nowrap>{{ ($card->price > $card->price_prev_month)? '+':'' }}¥{{ number_format($card->price - $card->price_prev_month) }}</td>
                    <td nowrap>{{ (new Carbon($card->price_at))->format('Y-m-d') }}</td>
                    @if (Auth::user() && Auth::user()->manager && session('manager_mode'))
                        <td nowrap>{{ $card->ImgWidth?? '' }}</td>
                        <td nowrap>{{ $card->ImgHeight?? '' }}</td>
                        <td nowrap>{{ $card->ImgAspectRatio?? '' }}</td>
                    @endif
                    <td nowrap>
                        @include('cards.detail.search', ['width' => 100])
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="xl:hidden">
<table>
    <?php
        $i = ($cond['showcounts']*$page);
    ?>
    @foreach (($cards? $cards : $favorites) as $item)
        <?php
            $card = $cards? $item : $item->card;
            $favorite_flag = Favorite::whereNull('deleted_at')->where('user_id', Auth::user()->id)->where('card_id', $card->id)->count();
            $i++;
            $add_str = $card->GetAddStrForSearch();
            ?>
        @if ($i%2)
        <tr class="bg-gray-100">
        @else
        <tr class="bg-white">
        @endif
            <td width="100">
                <div style="width:100px">
                    <a href="{{ route('card.detail').'?card_id='.$card->id }}">
                        <img src="{{ url('/storage/images/cards') }}/{{ $card->ImgFile }}" WIDTH="100" class="mx-auto">
                    </a>
                </div>
            </td>
            <td align="left">
                <table>
                    <tr>
                        <td valign="top" class="text-xs" width="70px" nowrap>
                             {{ $product_name }}名 
                        </td>
                        <td class="flex" width="26px">
                        @include('cards.detail.favorites', ['suffix' => 'a', 'size' => '20']) 
                        </td>
                        <td>
                            {{ $card->name }}
                        </td>
                    </tr>
                    @if (($category == 'card') || ($category == 'card_free') || ($category == 'new') || ($category == 'favorites'))
                        <tr>
                            <td class="text-xs" nowrap>パック</td>                        
                            <td></td>
                            <td>{{ $card->pack? $card->pack->name : '' }}</td>
                        </tr>
                        <tr>
                            <td class="text-xs" nowrap>レアリティ</td>                        
                            <td></td>
                            <td>{{ $card->rarity? $card->rarity->name : '' }}</td>
                        </tr>
                        <tr>
                            <td class="text-xs" nowrap>型番</td>                        
                            <td></td>
                            <td> {{ $card->model_number? $card->model_number->name : '' }}</td>
                        </tr>
                    @else
                    <tr height="15">
                        <td></td>
                        <td></td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-xs" nowrap>買取価格</td>
                        <td></td>
                        <td nowrap>¥{{ number_format($card->price) }}</td>
                    </tr>
                    <!--
                    <tr>
                        <td class="text-xs" nowrap>　価格更新日　</td>                        
                        <td class="text-xs"  nowrap> {{ (new Carbon($card->price_at))->format('Y-m-d') }}</td>
                    </tr>
                    -->
                </table>
            </td>
            <td nowrap class="pl-2 py-2">
                @include('cards.detail.search', ['width' => 70])
            </td>
        </tr>
    @endforeach
</table>
</div>
@else
<div class="max-w-6xl">
    登録がありません。
</div>
@endif
