<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            カード買取情報
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                    <div class="ml-4 my-0 mt-0 mb-0 mx-auto">
                        {{ $xquotes->appends(request()->query())->links() }}
                    </div>
                    @include('x.part')
                    <div class="ml-4 my-0 mt-0 mb-0">
                        {{ $xquotes->appends(request()->query())->links() }}
                    </div>
        </div>
    </div>
</x-app-layout>
