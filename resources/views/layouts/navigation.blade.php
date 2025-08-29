<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div style="background: #FBDB14;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 ">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="shrink-0 flex items-center mr-3">
                <a href="{{ route('top') }}">
                    <x-application-logo class="block h-14 w-auto fill-current text-gray-800" />
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden lg:flex lg:w-8/12 space-x-3 lg:space-x-6 -my-px mx-auto items-center justify-center">
                <!--
                <form class="lg:hidden" method="GET" action="{{route('card.index4')}}">
                    <input type="hidden" name="reset" value="1">
                    <button type="submit" class="box4 hover:bg-yellow-600"><div class="text-sm p-0 m-0 whitespace-nowrap">最新弾</div><div class="text-xs p-0 m-0 whitespace-nowrap">買取価格表</div></button>
                </form>
                <form class="lg:hidden" method="GET" action="{{route('card.index')}}">
                    <input type="hidden" name="reset" value="1">
                    <button type="submit" class="box4 hover:bg-yellow-600"><div class="text-sm p-0 m-0 whitespace-nowrap">カード</div><div class="text-xs p-0 m-0 whitespace-nowrap">買取価格表</div></button>
                </form>
                <form class="lg:hidden" method="GET" action="{{route('x.index')}}">
                    <button type="submit" class="box4 hover:bg-yellow-600"><div class="text-sm p-0 m-0 whitespace-nowrap">カード</div><div class="text-xs p-0 m-0 whitespace-nowrap">買取情報</div></button>
                </form>
                <form class="lg:hidden" method="GET" action="{{route('favorites.index')}}">
                    <button type="submit" class="box4 hover:bg-yellow-600"><div class="text-sm p-0 m-0 whitespace-nowrap"> いいね！</div><div class="text-xs p-0 m-0 whitespace-nowrap">一覧</div></button>
                </form>
                -->

                @if (Auth::user())
                    <div class="hidden lg:flex">
                    <x-nav-link :href="route('card.index4').'?reset=1'" :active="request()->routeIs('card.index4')">
                        最新弾
                    </x-nav-link>
                    </div>
                    <div class="hidden lg:flex">
                    <x-nav-link :href="route('card.index').'?reset=1'" :active="request()->routeIs('card.index')">
                        カード買取価格表
                    </x-nav-link>
                    </div>
                    @if (Auth::user()->member2 || Auth::user()->manager)
                        <div class="hidden xl:flex">
                        <x-nav-link :href="route('card.index2').'?reset=1'" :active="request()->routeIs('card.index2')">
                            サプライ買取価格表
                        </x-nav-link>
                        </div>
                        <div class="hidden xl:flex">
                        <x-nav-link :href="route('card.index3').'?reset=1'" :active="request()->routeIs('card.index3')">
                            パック買取価格表
                        </x-nav-link>
                        </div>
                    @endif
                    <div class="hidden lg:flex">
                    <x-nav-link :href="route('x.index')" :active="request()->routeIs('x.index')">
                        カード買取情報
                    </x-nav-link>
                    </div>
                    <div class="hidden lg:flex">
                    <x-nav-link :href="route('favorites.index')" :active="request()->routeIs('favorites.index')">
                        いいね！一覧
                    </x-nav-link>
                    </div>
                @endif
            </div>

            <!-- Settings Dropdown -->
            <div class="-my-px ml-2 sm:ml-4 md:ml-6 mr-1 sm:mr-2 md:mr-4 flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center ml-3 px-1 md:px-2 lg:px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-black bg-style-css hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()? Auth::user()->name : 'ゲスト' }}さん</div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                        <!-- Hamburger -->
                        <div class="ml-3 mr-0 items-center hidden">
                            <button class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </x-slot>

                    <x-slot name="content">
<!--
                        <div class="flex text-sm pl-2 pt-1 pb-1 sm:hidden bg-yellow-600">
                            @if (config("ユーザー氏名有効", 0) || config("ユーザーニックネーム有効", 0))
                                {{ Auth::user()? Auth::user()->name : 'ゲスト' }}さん
                            @else
                                {{ session('email') ?? "ユーザーログイン中" }}
                            @endif
                        </div>
-->
                        @if (Auth::user())
                            <x-dropdown-link class="lg:hidden" :href="route('card.index4').'?reset=1'">
                                最新弾
                            </x-dropdown-link>
                            <div class="lg:hidden flex justify-center"><hr style="width:90%"></div>
                            <x-dropdown-link class="lg:hidden" :href="route('card.index').'?reset=1'">
                                カード買取価格表
                            </x-dropdown-link>
                            @if (Auth::user()->member2 || Auth::user()->manager)
                                <x-dropdown-link class="xl:hidden" :href="route('card.index2').'?reset=1'">
                                    サプライ買取価格表
                                </x-dropdown-link>
                                <x-dropdown-link class="xl:hidden" :href="route('card.index3').'?reset=1'">
                                    パック買取価格表
                                </x-dropdown-link>
                            @endif
                            <div class="lg:hidden flex justify-center"><hr style="width:90%"></div>
                            <x-dropdown-link class="lg:hidden" :href="route('x.index')">
                                カード買取情報
                            </x-dropdown-link>
                            <x-dropdown-link class="block lg:hidden" :href="route('favorites.index')">
                                いいね！一覧
                            </x-dropdown-link>
                            <x-dropdown-link class="block" :href="route('shop.index')">
                                買取店舗マップ
                            </x-dropdown-link>
                            <x-dropdown-link class="block" :href="route('tutorial.index')">
                                チュートリアルクエスト
                            </x-dropdown-link>
                        @endif
                        <x-dropdown-link class="block" :href="route('faq.index')">
                            よくあるご質問
                        </x-dropdown-link>
                        <div class="lg:hidden flex justify-center"><hr style="width:90%"></div>
                        @if (Auth::user() && Auth::user()->manager)
                            <x-dropdown-link :href="route('manager.mode.store')">
                                @if (session('manager_mode'))
                                    カード編集モードON→OFF
                                @else
                                    カード編集モードOFF→ON
                                @endif
                            </x-dropdown-link>
                            <div class="flex justify-center"><hr style="width:90%"></div>
                        @endif
                        @if (Auth::user() && Auth::user()->manager)
                        <x-dropdown-link :href="route('manager.member.index')">
                                {{ __('Members') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('manager.member2.index')">
                                {{ __('Members2') }}
                            </x-dropdown-link>
                        @endif
                        @if (Auth::user() && Auth::user()->admin)
                            <x-dropdown-link :href="route('admin.manager.index')">
                                {{ __('Managers') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('admin.admin.index')">
                                {{ __('Admins') }}
                            </x-dropdown-link>
                        @endif
                        @if (Auth::user() && (Auth::user()->manager || Auth::user()->admin))
                            <div class="flex justify-center"><hr style="width:90%"></div>
                        @endif
                        @if (Auth::user())
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                        @endif

                        @if (Auth::user())
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        @endif
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
    </div>

    <div class="lg:hidden">
    <div style="height:0px; background-color: #000;margin:0px 0px 0px 0px"></div>
    <form id="form1" class="lg:hidden" method="GET" action="{{route('card.index4')}}">
        <input type="hidden" name="reset" value="1">
    </form>
    <form id="form2" class="lg:hidden" method="GET" action="{{route('card.index')}}">
        <input type="hidden" name="reset" value="1">
    </form>
    <form id="form3" class="lg:hidden" method="GET" action="{{route('x.index')}}">
    </form>
    <form id="form4" class="lg:hidden" method="GET" action="{{route('favorites.index')}}">
    </form>
    <div class="grid grid-cols-4 gap-1 bg-gray-300" style="padding:3px 2px;">
        <button form="form1" type="submit" class="box4 text-white bg-black hover:bg-gray-800"><div class="text-sm p-0 m-0 whitespace-nowrap">最新弾</div></button>
        <button form="form2" type="submit" class="box4 text-white bg-black hover:bg-gray-800"><div class="text-sm p-0 m-0 whitespace-nowrap">カード<div class="text-sm">買取価格表</div></div></button>
        <button form="form3" type="submit" class="box4 text-white bg-black hover:bg-gray-800"><div class="text-sm p-0 m-0 whitespace-nowrap">カード<div class="text-sm">買取情報</div></div></button>
        <button form="form4" type="submit" class="box4 text-white bg-black hover:bg-gray-800"><div class="text-sm p-0 m-0 whitespace-nowrap"> いいね！<div class="text-sm">一覧</div></div></button>
    </div>
    <div style="height:0px; background-color: #000; margin:0px 0px 0px 0px"></div>

    </div>
</nav>
