<?php
    $i = 1;
?>
@if ($questions->count()>0)
    @foreach ($questions as $question)
        <input type="checkbox" id="check{{ $i }}" class="accordion-hidden">
        <label for="check{{ $i }}" class="accordion-open flex items-start mt-6">
            <div>Q: </div>    
            <div class="ml-3">{{ $question->question }}</div>
        </label>
        <label for="check{{ $i }}" class="accordion-inner">
            <div>A: </div>
            <div class="ml-3"><?php echo(str_replace("\n", '<br>', str_replace("\r", '', $question->answer))) ?></div>
        </label>
        <?php
            $i++;
        ?>

    @endforeach
@else
    現在、登録がありません
@endif
