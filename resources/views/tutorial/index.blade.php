<?php
    $title = 'チュートリアルクエスト';
?>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $title }}
        </h2>
    </x-slot>
	<div class="main">
		<div class="content">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 py-6 sm:py-12">
                @include('tutorial.part')
            </div>
        </div>
    </div>
</x-app-layout>
