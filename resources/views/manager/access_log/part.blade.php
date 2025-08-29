<?php
    use App\Models\Content;
    use App\Models\TimePeriod;
    use App\Lib\Common;
    use Carbon\Carbon;
?>
@if ($access_logs->count()>0)
<div class="max-w-full">
    <table class="table-border text-sm m-0">
        <thead class="thead-dark">
            <tr>
                <th>ログID</th>
                <th>日時</th>
                <th>分類</th>
                <th>ログ種別</th>
                <th>レベル</th>
                <th>IPアドレス</th>
                <th>メッセージ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($access_logs as $access_log)
                <tr>
                    <td>{{ $access_log->id }}</td>
                    <td>{{ $access_log->created_at->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $access_log->log_category->name }}</td>
                    <td>{{ $access_log->log_category->log_type->name }}</td>
                    <td>レベル{{ $access_log->log_category->level }}</td>
                    <td>{{ $access_log->ip }}</td>
                    <td>{{ $access_log->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="max-w-6xl">
    登録がありません。
</div>
@endif
