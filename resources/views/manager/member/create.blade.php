<?php
    use Illuminate\Support\Str;

    $regist_key = Str::random(18);
?>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            会員権限の登録・削除
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('stored'))
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <div class="text-red-600">
                            @if (session('regist_key'))
                                ワンタイム登録URLが発行されました。<br>以下URLから1回のみユーザー登録可能です。<br><br><a href="{{ route('register').'?key='.session('regist_key') }}">{{ route('register').'?key='.session('regist_key') }}</a>
                            @else
                                メールアドレス{{ session('regist_email') }}が登録されました。<br>以下URLからユーザー登録可能です。<br><br><a href="{{ route('register') }}">{{ route('register') }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
            @if (0)
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <h2 class="mt-0 text-lg font-medium text-gray-900">
                            メールアドレスによる会員ユーザー登録
                        </h2>

                        <p class="mt-1 text-sm text-gray-600">
                            メールアドレスを登録すると、そのメールアドレスのみ、以下URLから新規ユーザー登録ができます<br>
                            <a href="{{ route('register') }}" class="text-blue-400">{{ route('register') }}</a>
                        </p>
                        <form method="POST" action="{{ route('manager.member2.store') }}" class="mt-6 space-y-6">
                            @csrf
                            <div>
                                <x-input-label for="email2" value="メールアドレス" />
                                <x-text-input id="email2" class="block mt-1 w-full" name="email2" />
                                <x-input-error :messages="$errors->get('email2')" class="mt-2" />
                            </div>
                            <div>
                                <x-primary-button>登録</x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="pb-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="mt-0 text-lg font-medium text-gray-900">
                        ワンタイム登録URLによる会員ユーザー登録
                    </h2>

                    <p class="mt-1 text-sm text-gray-600">
                        レジストキーを登録すると、１回のみ、指定URLから新規ユーザー登録ができます<br>
<!--                        <a href="{{ route('register').'?key='.$regist_key }}" class="text-blue-400">{{ route('register').'?key='.$regist_key }}</a>
-->
                    </p>
                    <form method="POST" action="{{ route('manager.member.store_key') }}" class="mt-6 space-y-6">
                        @csrf
                        <div>
                            <x-input-label for="regist_key" value="レジストキー" />
                            <x-text-input id="regist_key" class="block mt-1 w-full text-gray-400" name="regist_key" value="{{ $regist_key }}" readonly />
                            <x-input-error :messages="$errors->get('regist_key')" class="mt-2" />
                        </div>
                        <div>
                            <x-primary-button>登録</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="pb-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="mt-0 text-lg font-medium text-gray-900">
                        ユーザーの会員閲覧権限を登録・削除
                    </h2>

                    <p class="mt-1 text-sm text-gray-600">
                        会員閲覧権限を登録・削除するユーザーのメールアドレスを入力して「確認」ボタンを押してください。
                    </p>
                    <form method="POST" action="{{ route('manager.member.create') }}" class="mt-6 space-y-6">
                        @csrf
                        <div>
                            <x-input-label for="email" value="メールアドレス" />
                            <x-text-input id="email" class="block mt-1 w-full" name="email" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-primary-button>確認</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
