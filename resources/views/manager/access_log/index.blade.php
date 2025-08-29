<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            アクセスログ
        </h2>
    </x-slot>

    <div class="py-9">
        <div class="mx-auto sm:px-6 lg:px-8" style="max-width:{{ env('MAX_WIDTH_ACCESS_LOG') }}px">
            <div class="max-w-full mx-auto sm:px-6 lg:px-8 flex sm:justify-center">
                <form method="GET" action="{{ route('manager.access_log.index') }}">
                    <div class="mx-auto my-0 mt-1 mb-0 xl:flex xl:items-center">
    
                        <div class="mt-2 mr-6 flex flex-nowrap items-center">
                            <label for"log_category_id" class="ml-0 inline-block whitespace-nowrap">分類</label>
                            <select class="ml-1" id="log_category_id" name="log_category_id" onchange="submit(this.form)">
                                <option value="">すべて</option>
                                @foreach ($log_categories as $log_category)
                                <option value="{{ $log_category->id }}"{{ ($cond['log_category_id']==$log_category->id)? ' selected' : '' }}>（{{ $log_category->log_type->name }}レベル{{ $log_category->level }}）{{ $log_category->name }}</option>
                                @endforeach
                            </select>

                            <label class="flex items-center pl-1">
                                <div class="flex items-center ml-3">
                                    <input type="checkbox" id="show_higher_levels" name="show_higher_levels" onchange="submit(this.form)" {{ $cond['show_higher_levels']? 'checked' : '' }} /><span class="ml-1 inline-block whitespace-nowrap">上位レベルのログをすべて表示</span>
                                </div>
                            </label>
                        </div>

                        <div class="mt-2 flex flex-nowrap items-center">
                            <div class="flex flex-nowrap items-center">
                                <label for"keyword" class="whitespace-nowrap">検索ワード</label>
                                <input name="keyword" class="ml-2" type="text" value="{{ $request->has('keyword')? $request->keyword : '' }}"></input>
                            </div>

                            <div class="flex-nowrap">
                                <select class="ml-5" name="showcounts" onchange="submit(this.form)">
                                @for ($i = 0; $i < count($options['showcounts']['value']); $i++)
                                    <option value="{{ $options['showcounts']['value'][$i] }}"{{ ($options['showcounts']['value'][$i]==$cond['showcounts'])? ' selected' : '' }}>{{$options['showcounts']['text'][$i]}}</option>
                                @endfor
                                </select>
                            </div>

                            <div class="flex items-center gap-4 ml-4">
                                <x-primary-button class="whitespace-nowrap">
                                    検索
                                </x-primary-button>
                            </div>

                            <a href="{{ route('manager.access_log.index') }}?reset=1" class="ml-6 text-gray-600 inline-block whitespace-nowrap">リセット</a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">
                    <div class="ml-4 my-0 mt-0 mb-0">
                        {{ $access_logs->appends(request()->query())->links() }}
                    </div>
                    @include('manager.access_log.part')
                    <div class="ml-4 my-0 mt-0 mb-0">
                        {{ $access_logs->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
