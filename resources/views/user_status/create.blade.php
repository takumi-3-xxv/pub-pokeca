<?php
    $right = '権限';
    if ($user_status == 'user')
        $right = '';
?>
<?php
    if ($user_status == 'user')
        $title = __($user_status) . __('Delete ');
    else
        $title = __($user_status) . __('Create / Delete ');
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
                    @if ($user)
                        <form method="post" action="{{ route($route_send_prefix.'.'.$user_status.'.'.'store') }}">
                        @csrf
                        <div class="max-w-xl">
                            <div class="mb-4 text-sm text-gray-600">
                            @if ($regist_flag)
                                このユーザーは{{ __($user_status) }}登録されていません。登録しますか？
                            @else
                                このユーザーは{{ __($user_status) }}登録されています。{{ __($user_status) }}{{ $right }}を削除しますか？
                            @endif
                            </div>
                            <!-- NickName -->
                            @if (config("ユーザーニックネーム有効", 0))
                                <div class="mt-4">
                                    <x-input-label for="nickname" value="{{ __('NickName') }}" />
                                    <x-text-input id="nickname" class="block mt-1 w-full text-gray-400" type="text" name="nickname" value="{{ old('nickname', $user->nickname) }}" required readonly />
                                    <x-input-error :messages="$errors->get('nickname')" class="mt-2" />
                                </div>
                            @endif
                            <!-- return_name -->
                            <input type="hidden" id="return_name" name="return_name" value="{{ $return_name }}"  />
                            <!-- return_url -->
                            <input type="hidden" id="return_url" name="return_url" value="{{ $return_url }}"  />
                            <!-- user_id -->
                            <input type="hidden" id="user_id" name="user_id" value="{{ $user->id }}"  />
                            <!-- regist_flag -->
                            <input type="hidden" id="regist_flag" name="regist_flag" value="{{ (string)((int)$regist_flag) }}"  />

                            <!-- Email Address -->
                            <div class="mt-4">
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" class="block mt-1 w-full text-gray-400" type="email" name="email" value="{{ old('email', $email) }}" required readonly />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                            @if ($regist_flag)
                            @if (isset($affiliate_rate_pct))
                                <div class="mt-4 flex align-middle">
                                    <x-input-label for="affiliate_rate_pct" value="報酬割合：" />
                                    <x-text-input id="affiliate_rate_pct" class="block mt-1 ml-2 w-20" type="text" name="affiliate_rate_pct" value="{{ old('affiliate_rate_pct', $affiliate_rate_pct) }}" required /><div class="ml-2">%</div>
                                    <x-input-error :messages="$errors->get('affiliate_rate_pct')" class="mt-2" />
                                </div>
                                <div class="flex items-center mt-4">
                            @endif
                            @endif
                                <div class="mt-5">
                                @if ($regist_flag)
                                    <x-primary-button>{{ __($user_status) }}の登録</x-primary-button>
                                @else
                                    <x-primary-button>{{ __($user_status) }}{{ $right }}の削除</x-primary-button>
                                @endif
                                </div>
                            </div>
                        </div>
                        </form>
                    @else
                        <form method="post" action="{{ route($route_send_prefix.'.'.$user_status.'.'.'create') }}">
                        @csrf
                            <div class="max-w-xl">
                                <div class="mb-4 text-sm text-gray-600">
                                @if ($user_status == 'user')
                                    削除するユーザーのメールアドレスを入力して「{{ __('Confirm') }}」ボタンを押してください。
                                @else
                                    {{ __($user_status) }}{{ $right }}を登録・削除するユーザーのメールアドレスを入力して「{{ __('Confirm') }}」ボタンを押してください。
                                @endif
                                </div>
                                
                                <div>
                                    <x-input-label for="email" :value="__('Email')" />
                                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" value="{{ old('email') }}" required autocomplete="email" />
                                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                                </div>
                                <div class="flex items-center mt-4">
                                    <x-primary-button>{{ __('Confirm') }}</x-primary-button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
