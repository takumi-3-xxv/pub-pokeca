<?php
    $product_name = 'カード';
?>
<x-app-layout>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        
            <form method="get" action="{{ route('card.index') }}" onsubmit="return TextFormClear()">
                <div class="flex items-center space-x-1 mx-auto justify-center">
                    <x-text-input id="key_name" name="key_name" value="{{ $cond['key_name']? $cond['key_name'] : $product_name.'名で検索' }}" onfocus="TextFormControl(this, '{{ $product_name }}名で検索', 1)" onfocusout="TextFormControl(this, '{{ $product_name }}名で検索', 0)" />
                    <input type="hidden" name="pack" value="0">
                    <input type="hidden" name="key_model" value="">
                    <input type="hidden" name="price_low" value="">
                    <input type="hidden" name="price_high" value="">
                    <input type="hidden" name="sort" value="price_high">
                    <input type="hidden" name="showcounts" value="{{ $cond['showcounts'] }}">
                    
                    <div class="flex items-center gap-4 ml-2">
                        <x-primary-button class="ml-2">検索</x-primary-button>
                    </div>
                    <script>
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
            <div class="text-xl mt-6 mx-auto flex justify-center">
                週間価格高騰ランキング
            </div>
            <div class="mt-3 bg-white shadow-sm sm:rounded-lg p-3 sm:p-6">
                <div class="max-w-8xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    <div class="overflow-box flex space-x-2">
                        <?php
                            $i = 1;
                        ?>
                        @foreach ($cards_d_price_high as $card)
                            @include('cards.top.card-list', ['card' => $card, 'i' => $i++])
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-end text-xs mt-2 mr-2">
                    <a href="{{ route('card.index') }}?reset=1&sort=price_prev_week_high">
                        →もっと見る
                    </a>
                </div>
            </div>
            <div class="text-xl mt-6 mx-auto flex justify-center">
                週間価格下落ランキング
            </div>
            <div class="mt-3 bg-white shadow-sm sm:rounded-lg p-3">
                <div class="max-w-8xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    <div class="overflow-box flex space-x-2">
                        <?php
                            $i = 1;
                        ?>
                        @foreach ($cards_d_price_low as $card)
                            @include('cards.top.card-list', ['card' => $card, 'i' => $i++])
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-end text-xs mt-2 mr-2">
                    <a href="{{ route('card.index') }}?reset=1&sort=price_prev_week_low">
                        →もっと見る
                    </a>
                </div>
            </div>
            <div class="text-xl mt-6 mx-auto flex justify-center">
                注目カードランキング
            </div>
            <div class="mt-3 bg-white shadow-sm sm:rounded-lg p-3">
                <div class="max-w-8xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    <div class="overflow-box flex space-x-2">
                        <?php
                            $i = 1;
                        ?>
                        @foreach ($cards_attention as $card)
                            @include('cards.top.card-list', ['card' => $card, 'i' => $i++])

                        @endforeach
                    </div>
                </div>
                <div class="flex justify-end text-xs mt-2 mr-2">
                    <a href="{{ route('card.index') }}?reset=1&sort=attention_high">
                        →もっと見る
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
