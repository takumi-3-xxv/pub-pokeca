<x-guest-layout>
    <header>
        <p class="mb-4 text-sm text-gray-600">
        メールに届いたワンタイムパスワードを入力してください
        </p>
    </header>
    <form method="POST" action="{{ $post_url }}">
        @csrf
        @if (old('regist_key', $request->has('regist_key')))
            <input type="hidden" name="regist_key" value="{{ old('regist_key', $request->regist_key) }}" />
        @endif
        @if (old('subscription_id', $request->has('subscription_id')) && old('subscription_pwd', $request->has('subscription_pwd')))
            <input type="hidden" name="subscription_id" value="{{ old('subscription_id', $request->subscription_id) }}" />
            <input type="hidden" name="subscription_pwd" value="{{ old('subscription_pwd', $request->subscription_pwd) }}" />
        @endif

        @if (($process_type == "regist_user") || ($process_type == "change_profile") || ($process_type == "change_profile_wo_email"))
            <!-- Name -->
            @if (config("ユーザー氏名有効", 0))
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full text-gray-400" type="text" name="name" value="{{ old('name', $request->name) }}" required readonly />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            @endif

            <!-- NickName -->
            @if (config("ユーザーニックネーム有効", 0))
            <div>
                <x-input-label for="nickname" :value="__('NickName')" />
                <x-text-input id="nickname" class="block mt-1 w-full text-gray-400" type="text" name="nickname" value="{{ old('nickname', $request->nickname) }}" required readonly />
                <x-input-error :messages="$errors->get('nickname')" class="mt-2" />
            </div>
            @endif
        @endif
        <!-- process_type -->
        <input type="hidden" id="process_type" name="process_type" value="{{ $process_type }}"  />

        <!-- return_url -->
        <input type="hidden" id="return_url" name="return_url" value="{{ $return_url }}"  />

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full text-gray-400" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- One-time Password -->
        <div class="mt-4">
            <x-input-label for="otpwd" :value="__('OneTimePassword')" />

            <x-text-input id="otpwd" class="block mt-1 w-full"
                            type="text"
                            name="otpwd"
                            required />

            <x-input-error :messages="$errors->get('otpwd')" class="mt-2" />
        </div>

        @if (($process_type == "regist_user") || ($process_type == "reset_password"))
        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        @endif

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ $from_url }}">
                {{ __('Back') }}
            </a>
            <x-primary-button class="ml-4">
                @if ($process_type == "guest_login")
                {{ __('Log in') }}
                @else
                {{ __('Register') }}
                @endif
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
