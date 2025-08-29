<div class="mt-0">
    <a href="https://jp.mercari.com/search?keyword={{ str_replace('+', '%20', urlencode('ポケカ '.$card->GetNameForSearch().$add_str)); }}">
        <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 bg-red-500 hover:bg-red-400 focus:bg-red-400 active:bg-red-400 justify-center" style="width:{{ $width }}px">メルカリ</button>
</a>
</div>
<div class="mt-1">
    <form method="GET" action="https://magi.camp/items/search">
        <input type="hidden" name="forms_search_items[keyword]" value="{{ $card->GetNameForSearch().$add_str }}" />
        <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 bg-violet-800 hover:bg-violet-700  focus:bg-violet-700 active:bg-violet-700 justify-center" style="width:{{ $width }}px">magi</button>
    </form>
</div>
<div class="mt-1">
    <form method="GET" action="https://fril.jp/s">
        <input type="hidden" name="query" value="ポケカ {{ $card->GetNameForSearch().$add_str }}" />
        <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 bg-blue-800 hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-700 justify-center" style="width:{{ $width }}px">ラクマ</button>
    </form>
</div>
<div class="mt-1">
    <form method="GET" action="https://paypayfleamarket.yahoo.co.jp/search/{{ str_replace('+', '%20', urlencode('ポケカ ' . $card->GetNameForSearch().$add_str)) }}">
        <input type="hidden" name="page" value="1" />
        <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 bg-red-500 hover:bg-red-400 focus:bg-red-400 active:bg-red-400 justify-center" style="width:{{ $width }}px">Y!フリマ</button>
    </form>
</div>
