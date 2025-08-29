<x-guest-layout>
    <header>
        <p class="mb-4 text-sm text-gray-700">
        @if ($guest == 0)
            {{ __('Register:') }}
        @else
            {{ __('Guest Log-in').":" }}
        @endif
        </p>
    </header>

        @if ($guest == 0)
        <form method="POST" action="{{ route('register.otpwd') }}">
        @else
        <form method="POST" action="{{ route('guest.otpwd') }}">
        @endif
        @csrf

        @if ($request->key)
            <input type="hidden" name="regist_key" value="{{ $request->key }}" />
        @else
            <div class="mt-4">
                <x-input-label for="subscription_id" value="新規登録専用ID" />
                <x-text-input id="subscription_id" class="block mt-1 w-full" type="text" name="subscription_id" value="{{ old('subscription_id') }}" required autofocus autocomplete="subscription_id" />
                <x-input-error :messages="$errors->get('subscription_id')" class="mt-2" />
            </div>
            <div class="mt-4">
                <x-input-label for="subscription_pwd" value="新規登録専用パスワード" />
                <x-text-input id="subscription_pwd" class="block mt-1 w-full" type="password" name="subscription_pwd" value="{{ old('subscription_pwd') }}" required autofocus autocomplete="subscription_pwd" />
                <x-input-error :messages="$errors->get('subscription_pwd')" class="mt-2" />
            </div>
        @endif

        @if ($guest == 0)
            <!-- Name -->
            @if (config("ユーザー氏名有効", 0))
            <div class="mt-4">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            @endif

            <!-- NickName -->
            @if (config("ユーザーニックネーム有効", 0))
            <div class="mt-4">
                <x-input-label for="nickname" :value="__('NickName')" />
                <x-text-input id="nickname" class="block mt-1 w-full" type="text" name="nickname" value="{{ old('nickname') }}" required autofocus autocomplete="nickname" />
                <x-input-error :messages="$errors->get('nickname')" class="mt-2" />
            </div>
            @endif
        @endif

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            @if ($guest == 0)
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
            @endif

            <x-primary-button class="ml-4">
                {{ __('Send one time password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
