<?php
    $title = __($list_name);
?>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $title }}
        </h2>
    </x-slot>
	<div class="main">
		<div class="content">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <form method="GET" action="{{ route($route_send_prefix.'.'.$user_status.'.create') }}">
                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ml-4">
                        {{ __('regist / delete '.$user_status) }}
                    </x-primary-button>
                </div>
                </form>
            @include('user_status.part')
            </div>
        </div>
    </div>
</x-app-layout>
