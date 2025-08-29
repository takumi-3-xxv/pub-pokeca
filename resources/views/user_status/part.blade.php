@if ($users->count()>0)
    <table class="table-border text-sm m-0">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>ニックネーム</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->nickname }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
<div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
    <div class="max-w-xl">
        現在、{{ __($user_status) }}はいません
    </div>
</div>
@endif
