@if ($xquotes->count()>0)
            @foreach ($xquotes as $xquote)
                    <?php echo($xquote->html) ?>
            @endforeach
@else
<div class="max-w-6xl">
    登録がありません。
</div>
@endif
