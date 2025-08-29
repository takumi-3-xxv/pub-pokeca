<?php
    use Carbon\Carbon;
    $border_color = 'border-blue-400';
    $tr_border_y = 'border-y-2';
    $th_class = 'bg-gray-100';
    $td_class = 'bg-gray-100';
    $sig_day = ($card->d_price_prev_day > 0)? '+' : '';
    $sig_week = ($card->d_price_prev_week > 0)? '+' : '';
    $sig_month = ($card->d_price_prev_month > 0)? '+' : '';
?>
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
<div class="max-w-md">
    <table class="{{ $class }} border-collapse border {{ $border_color }} border-x-0 border-y-4">
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
            <th class="{{ $th_class }}" width="150">カード名</th>
            <td class="{{ $td_class }}" width="250"><div class="flex items-center justify-around"><span style="visibility:hidden">@include('cards.detail.favorites', ['suffix' => 'z', 'size' => '20'])</span>{{ $card->name }}@include('cards.detail.favorites', ['suffix' => $suffix, 'size' => '20'])</div></td>
        </tr>
        @if ($card->rarity)
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
            <th class="{{ $th_class }}">レアリティ</th>
            <td class="{{ $td_class }}">{{ $card->rarity->name }}</td>
        </tr>
        @endif
        @if ($card->model_number)
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
            <th class="{{ $th_class }}">型番</th>
            <td class="{{ $td_class }}">{{ $card->model_number->name }}</td>
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
        @endif
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
            <th class="{{ $th_class }}">買取価格</th>
            <td class="{{ $td_class }}">¥{{ number_format($card->price) }}</td>
        </tr>
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
            <th class="{{ $th_class }}">前日比</th>
            <td class="{{ $td_class }}">{{ $sig_day . '¥' . number_format($card->d_price_prev_day) }}</td>
        </tr>
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
            <th class="{{ $th_class }}">前週比</th>
            <td class="{{ $td_class }}">{{ $sig_week . '¥' . number_format($card->d_price_prev_week) }}</td>
        </tr>
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
            <th class="{{ $th_class }}">前月比</th>
            <td class="{{ $td_class }}">{{ $sig_month . '¥' . number_format($card->d_price_prev_month) }}</td>
        </tr>
        <tr class="{{ $border_color }} {{ $tr_border_y }}">
            <th class="{{ $th_class }}">価格更新日</th>
            <td class="{{ $td_class }}">{{ (new Carbon($card->price_at))->format('Y-m-d') }}</td>
        </tr>
    </table>
</div>