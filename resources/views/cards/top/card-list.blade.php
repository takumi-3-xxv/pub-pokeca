<div class="text-center mx-1" style="width:120px">
    <?php
        $top_x = '';
        if ($i <= 3)
            $top_x = 'top' . $i;
        $add_str = $card->GetAddStrForSearch();
    ?>
    <div class="ranking {{ $top_x }} mx-auto my-2">
        {{$i}}
    </div>
    <div style="width:120px; height:170px" class="flex items-center justify-center overflow-hidden">
        <a href="{{ route('card.detail').'?card_id='.$card->id }}">
            <img src="{{ url('/storage/images/cards') }}/{{ $card->ImgFile }}" class="mx-auto">
        </a>
    </div> 
    <div class="mx-auto text-xs text-blue-400 mt-3 flex justify-center" style="max-width:110px">
        <div class="overflow-box whitespace-nowrap">
            <a href="{{ route('card.detail').'?card_id='.$card->id }}">
                {{ $card->name }}
            </a>
        </div>
    </div>
    <div class="text-sm mt-2">
        ¥{{ number_format($card->price) }}
    </div>
    <div class="mt-2 mb-2">
        <a href="https://jp.mercari.com/search?keyword={{ str_replace('+', '%20', urlencode('ポケカ '.$card->GetNameForSearch().$add_str)); }}">
            <button class="inline-flex items-center px-3 py-1 border border-transparent rounded-md font-semibold text-xs text-white tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 bg-red-500 hover:bg-red-400 focus:bg-red-400 active:bg-red-400 justify-center" style="width:100px">メルカリ</button>
        </a>
    </div>
</div>
