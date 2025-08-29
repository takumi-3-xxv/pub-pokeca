<?php
    $user_status = session('user_status');
    $return_name = session('return_name');
    $return_url = session('return_url');
    $regist_flag = session('regist_flag');

    $right = '権限';
    if ($user_status == 'user')
        $right = '';
?>
<?php
    if ($user_status == 'user')
        $title = __($user_status) . __('Delete ');
    else
    {
        if ($regist_flag)
            $title = __($user_status) . "登録完了";
        else
           $title = __($user_status) . $right . "の削除完了";
    }
?>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $title }}
        </h2>
    </x-slot>
	<div class="main">
		<div class="content py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="mb-4 text-center">
                    @if ($regist_flag)
                        {{ __($user_status) }}登録が完了しました。
                    @else
                        {{ __($user_status) }}{{ $right }}の削除が完了しました。
                    @endif
                    </div>
                    @if ($return_url != "")
                        <div class="mt-10 text-sm text-center">
                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ $return_url }}">
                                {{ $return_name }}へ戻る
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
