<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- StyleSheet -->
        <link rel="stylesheet" href="{{ asset('/css/style.css').'?'.date('ymdHi',filemtime(public_path('/css/style.css'))) }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="bg-sheet min-h-screen">
            <div>
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between">
                            <div>
                                {{ $header }}
                            </div>
                            <div class="flex space-x-2">
                                @if (request()->routeIs('card.index'))
                                    <div class="xl:hidden">
                                        <form class="xl:hidden" method="GET" action="{{route('card.index2')}}">
                                            <input type="hidden" name="reset" value="1">
                                            <button type="submit" class="box5 hover:bg-blue-100"><div class="text-sm">サプライ</div></button>
                                        </form>
                                    </div>
                                    <div class="xl:hidden">
                                        <form class="xl:hidden" method="GET" action="{{route('card.index3')}}">
                                            <input type="hidden" name="reset" value="1">
                                            <button type="submit" class="box5 hover:bg-blue-100"><div class="text-sm">パック</div></button>
                                        </form>
                                    </div>
                                @endif
                                @if (request()->routeIs('card.index2'))
                                    <div class="xl:hidden">
                                        <form class="xl:hidden" method="GET" action="{{route('card.index')}}">
                                            <input type="hidden" name="reset" value="1">
                                            <button type="submit" class="box5 hover:bg-blue-100"><div class="text-sm">カード</div></button>
                                        </form>
                                    </div>
                                    <div class="xl:hidden">
                                        <form class="xl:hidden" method="GET" action="{{route('card.index3')}}">
                                            <input type="hidden" name="reset" value="1">
                                            <button type="submit" class="box5 hover:bg-blue-100"><div class="text-sm">パック</div></button>
                                        </form>
                                    </div>
                                @endif
                                @if (request()->routeIs('card.index3'))
                                    <div class="xl:hidden">
                                        <form class="xl:hidden" method="GET" action="{{route('card.index')}}">
                                            <input type="hidden" name="reset" value="1">
                                            <button type="submit" class="box5 hover:bg-blue-100"><div class="text-sm">カード</div></button>
                                        </form>
                                    </div>
                                    <div class="xl:hidden">
                                        <form class="xl:hidden" method="GET" action="{{route('card.index2')}}">
                                            <input type="hidden" name="reset" value="1">
                                            <button type="submit" class="box5 hover:bg-blue-100"><div class="text-sm">サプライ</div></button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </header>
            @endif
</div>

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
            @include('layouts.footer')
        </div>
        @include('components.scroll-button')
    </body>
</html>
