<?php
use App\Lib\Common;
$next_idx = [
    1   => 2,
    2   => 3,
    3   => 4,
    4   => 3,   
];
?>
@if ($accounts->count()>0)
<div class="max-w-6xl">
    <table class="table-border text-sm m-0">
        <thead class="thead-dark">
            <tr>
                <th>編集</th>
                <th>削除</th>
                <th>口座番号</th>
                <th>証券会社</th>
                <th>プラットフォーム</th>
                <th>稼働EA</th>
                <th>ステータス</th>
                <th>→変更</th>
                <th>ユーザー名</th>
                <th>作成日</th>
                <th>更新日</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($accounts as $account)
                <tr>
                    <td><x-primary-button>編集</x-primary-button></td>
                    <td>削除</td>
                    <td>{{ Common::DecryptForMtId($account->number) }}</td>
                    <td>{{ $account->company? $account->company->name : '' }}</td>
                    <td>{{ $account->platform->name }}</td>
                    <td>{{ $account->ea_param? $account->ea_param->ea_name : '' }}</td>
                    <td>{{ ($account->status? $account->status->name : '') }}</td>
                    <td>→{{ DB::table('statuses')->Find($next_idx[$account->status_id])->name }}</td>
                    <td>{{ Common::DecryptForUserName($account->user_name) }}</td>
                    <td>{{ $account->created_at->format('Y-m-d') }}</td>
                    <td>{{ $account->updated_at->format('Y-m-d') }}</td>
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
