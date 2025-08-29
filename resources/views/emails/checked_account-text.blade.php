{{ $user_name }}さん、こんにちは。


EA利用申請をしていただき、有難う御座います。

確認出来ましたので、最後に一万以上の入金だけお願いできますでしょうか？

入金完了しましたら、以下リンクから入金完了連絡をお願いします。
ご連絡頂いてから、口座承認をいたします。

# 入金完了連絡
<?php echo($url_update_deposit.PHP_EOL) ?>
@if ($url_guide)


また、以下に通貨ペアや注意事項などありますので、ご覧になっておいて下さい。

#{{ $ea_name }}について
<?php echo($url_guide.PHP_EOL) ?>
@endif


宜しくお願い致します。


@include('emails.footer-text')