<form class="flex" method="POST" action="{{ route('favorites.store') }}">
    @csrf
    <input type="hidden" name="card_id" value="{{ $card->id }}" />
    <input type="hidden" name="return_url" value="{{ request()->fullUrl() }}" />
    <button type="submit" onclick="return PostFavorite('<?php echo($card->id);?>')">
    <span id="favorite_{{ $card->id }}_1{{ $suffix }}" style="width:{{ $size }}px; height:{{ $size }}px" class="items-center {{ ($favorite_flag ? 'flex' : 'hidden') }}"><img src="{{ url('images/favorite_red.png') }}"></span>
    <span id="favorite_{{ $card->id }}_0{{ $suffix }}" style="width:{{ $size }}px; height:{{ $size }}px; opacity:0.6" class="items-center {{ ($favorite_flag ? 'hidden' : 'flex') }}"><img src="{{ url('images/favorite_gray.png') }}"></span>
    </button>
</form>
