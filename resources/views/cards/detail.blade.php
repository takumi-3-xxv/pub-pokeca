<?php
    $add_str = $card->GetAddStrForSearch();
?>
<x-app-layout>
    <div class="pt-0 md:pt-3 pb-6">
        <div class="max-w-5xl mx-auto sm:px-6 lgmd:px-8">
            @if (Auth::user() && Auth::user()->manager && session('manager_mode'))
            <div class="mt-6 py-6 bg-white shadow-sm sm:rounded-lg">
                <div class="max-w-4xl mx-auto sm:px-6 md:px-8 space-y-9 my-3">
                    <div class="font-bold">
                        カードID: {{ $card->id }}
                    </div>
                    <div>
                        <form method="POST" action="{{ route('manager.edit_card.store') }}">
                            @csrf
                            <input type="hidden" name="card_id" value="{{ $card->id }}">
                            <span class="font-bold">カード名/商品名：</span>
                            <x-text-input class="w-80" name="name" value="{{ $card->name }}" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            <x-primary-button class="ml-1 mt-2">カード名/商品名を変更</x-primary-button>
                        </form>
                    </div>
                    <div>
                        <form method="POST" action="{{ route('manager.edit_card.store') }}">
                            @csrf
                            <input type="hidden" name="card_id" value="{{ $card->id }}">
                            <span class="font-bold">カード名/商品名（検索用）：</span>
                            <x-text-input class="w-80" name="name_for_search" value="{{ $card->GetNameForSearch() }}" />
                            <x-input-error :messages="$errors->get('name_for_search')" class="mt-2" />
                            <x-primary-button class="ml-1 mt-2">カード名/商品名（検索用）を変更</x-primary-button>
                        </form>
                    </div>
                    <div>
                        <form method="POST" action="{{ route('manager.edit_card.store') }}">
                            @csrf
                            <input type="hidden" name="card_id" value="{{ $card->id }}">
                            <span class="font-bold">分類：</span>
                            <select name="category_id">
                                @foreach ($categories as $category)
                                    <option class="text-sm" value="{{ $category->id }}" {{ ($category->id == $card->category_id)? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                            <x-primary-button class="ml-1 mt-2">分類を変更</x-primary-button>
                        </form>
                    </div>
                    <div>
                        <form method="POST" action="{{ route('manager.edit_card.store') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="card_id" value="{{ $card->id }}">
                            <span class="font-bold">画像：</span>
                            <input type="file" name="img_file" accept=".jpg">
                            <x-input-error :messages="$errors->get('img_file')" class="mt-2" />
                            <x-primary-button class="ml-1 mt-2">画像をアップロード</x-primary-button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
            <div class="mt-6 py-6 bg-white shadow-sm sm:rounded-lg">
                <div class="max-w-4xl mx-auto sm:px-6 md:px-8 space-y-6 mt-3">
                    <div class="flex justify-between">
                        <div style="width:350px">
                            <img src="{{ url('/storage/images/cards') }}/{{ $card->ImgFile }}" width="350" class="mx-0">
                        </div>
                        <div  class="flex items-center">
                            <div class="hidden md:block">
                                <div class="flex justify-center" style="width:448px">
                                    @include('cards.detail.data', ['class' => 'mx-auto mb-10', 'suffix' => 'a'])
                                </div>
                                <div class="flex justify-center">
                                    <div>
                                        @include('cards.detail.search', ['width' => 100])
                                    </div>
                                </div>
                            </div>
                            <div style="width:130px" class="md:hidden">
                                <div class="flex justify-center">
                                    <div>
                                        @include('cards.detail.search', ['width' => 100])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="max-w-md mx-auto md:hidden">
                        @include('cards.detail.data', ['class' => 'mx-auto mt-12', 'suffix' => 'b'])
                    </div>
                </div>
                <div class="max-w-3xl mt-12 mx-auto sm:px-6 md:px-8 space-y-6">
                    <table>
                        <tr>

                            <div class="graph">
                                <div>
                                    <canvas id="myChart"></canvas>
                                </div>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.bundle.min.js"></script>
                                <script>
                                    const ctx = document.getElementById('myChart');

                                    var chart = new Chart(ctx, {
                                        // The type of chart we want to create
                                        type: 'line',

                                        // The data for our dataset
                                        data: {
                                            datasets: [
                                            {
                                                label: '買取価格推移',
                                                backgroundColor: 'rgb(225, 245, 245)',
                                                fill: false,
                                                borderWidth: 3,
                                                borderColor: 'rgb(75, 192, 192)',
                                                tension: 0, // 直線にする
                                                radius: 0,
                                                data: [
                                                    <?php
                                                        $str = "";
                                                        
                                                        for ($i=0; $i<count($histories); $i++)
                                                        {
                                                            $str .= "{x: '".$histories[$i]->created_at."', y: ".$histories[$i]->price."},";
                                                            if ($histories[$i]->holded_at)
                                                                $str .= "{x: '".$histories[$i]->holded_at."', y: ".$histories[$i]->price."},";
                                                        }
                                                        $str = rtrim($str, ",");
                                                        echo($str);
                                                    ?>
                                                ],
                                            }]
                                        },

                                        // Configuration options go here
                                        options: {
                                            legend: {
                                                labels: {
                                                    fontSize: 15,
                                                }

                                            },
                                            scales: {
                                                yAxes: [{
                                                    ticks: {
                                                        min: 0,
                                                        fontSize: 15,
                                                        callback: function(label, index, labels) {
                                                            return '¥'+label.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                                                        }
                                                    }
                                                }],
                                                xAxes: [{
                                                    type: 'time',
                                                    //! distribution に linear を指定
                                                    distribution: 'linear',
                                                    ticks: {
                                                        fontSize: 15,
                                                    },
                                                    time: {
                                                        unit: 'week',
                                                        isoWeekday: true
                                                    }
                                                }],
                                            }
                                        }
                                    });
                                </script>
                            </div>
                        
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
