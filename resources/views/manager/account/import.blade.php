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

                <form method="post" action="{{ route('manager.account.store') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <x-input-label for="csvfile" value="CSVファイル" />
                        <input type="file" name="csvfile" id="csvfile" accept=".csv" required />
                        <x-input-error class="mt-2" :messages="$errors->get('csvfile')" />
                    </div>

                    </div>

                    <div class="flex items-center gap-4 mt-6">
                        <x-primary-button>インポート</x-primary-button>
                    </div>
                </form>
                
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
