<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            口座登録
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
<!--
                <header>
                    <h2 class="text-lg font-medium text-gray-900">
                        {{ __('Profile Information') }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-600">
                        {{ __("Update your account's profile information and email address.") }}
                    </p>
                </header>
-->

                <form method="post" action="{{ route('manager.account.store') }}" class="mt-6 space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="number" value="口座番号（半角数字）" />
                        <x-text-input id="number" name="number" type="text" class="mt-1 block w-full" :value="old('number')" required autofocus autocomplete="number" />
                        <x-input-error class="mt-2" :messages="$errors->get('number')" />
                    </div>

                    <div>
                        <x-input-label for="name" value="ユーザー名（任意）" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" autofocus autocomplete="name" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required autocomplete="username" />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
<!--
                            <div>
                                <p class="text-sm mt-2 text-gray-800">
                                    {{ __('Your email address is unverified.') }}

                                    <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('Click here to re-send the verification email.') }}
                                    </button>
                                </p>

                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-2 font-medium text-sm text-green-600">
                                        {{ __('A new verification link has been sent to your email address.') }}
                                    </p>
                                @endif
                            </div>
-->
                    </div>

                    <div>
                        <x-input-label for="company_id" value="証券会社" />
                        <select class="mt-1" name="company_id">
                            <option value="0">（証券会社を選択）</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}"{{ ($company->id==old('company_id', 0))? ' selected' : '' }}>{{ $company->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('company_id')" />
                    </div>

                    <div>
                        <x-input-label for="ea_param_id" value="稼働EA" />
                        <select class="mt-1" name="ea_param_id">
                            <option value="0">（EAを選択）</option>
                            @foreach ($ea_params as $ea_param)
                                <option value="{{ $ea_param->id }}"{{ ($ea_param->id==old('ea_param_id', 0))? ' selected' : '' }}>{{ $ea_param->ea_name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('ea_param_id')" />
                    </div>

                    <div>
                        <x-input-label for="status_id" value="ステータス" />
                        <select class="mt-1" name="status_id">
                            <option value="0">（ステータスを選択）</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}"{{ ($status->id==old('status_id', 0))? ' selected' : '' }}>{{ $status->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status_id')" />
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <x-primary-button>登録</x-primary-button>
                    </div>
                </form>
                
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
