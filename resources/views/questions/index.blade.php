<?php
    $title = 'よくあるご質問';
    $search_msg = 'Q&Aをキーワード検索';
?>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $title }}
        </h2>
    </x-slot>
    <style>
        .accordion {
        width: 100%;
        }

        /* inputのチェックボックスを非表示 */
        .accordion-hidden {
        display: none;
        }

        /* 見出しボタン部分 */
        .accordion-open {
          display: block;
          padding: 10px 80px 10px 10px;
          background: #ffd877;
          cursor: pointer;
          margin: 5px 0;
          position: relative;
        }
  
        /* ＋アイコン */
        .accordion-open::before,
        .accordion-open::after {
        content: '';
        width: 20px;
        height: 3px;
        background: #000;
        position: absolute;
        top: 50%;
        right: 5%;
        transform: translateY(-50%);
        }

        /* アイコンのー */
        .accordion-open::after {
        transform: translateY(-50%) rotate(90deg);
        transition: .5s;
        }

        /* アコーディオンが開いたらーに */
        .accordion-hidden:checked+.accordion-open:after {
        transform: translateY(-50%) rotate(0);
        }

        /* アコーディオン中身部分 */
        .accordion-inner {
        display: block;
        height: 0;
        overflow: hidden;
        padding: 0;
        opacity: 0;
        transition: 0.5s;
        /* 表示速度の設定 */
        cursor: pointer;
        }

        /* チェックボックスにチェックが入ったら中身部分を表示する */
        .accordion-hidden:checked+.accordion-open+.accordion-inner {
        height: auto;
        opacity: 1;
        padding: 10px 0px;
        }
        /* ↑ここまで共通 */

        .accordion_qa .accordion-open {
        padding-left: 2.5em;
        }

        .accordion_qa .accordion-hidden:checked+.accordion-open+.accordion-inner {
        height: auto;
        opacity: 1;
        padding: 10px 10px 10px 2.5em;
        }
        /* Q&A追加ここまで */

        .accordion-hidden:checked+.accordion-open+.accordion-box {
        height: auto;
        opacity: 1;
        padding: 10px;
        }
    </style>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mx-auto flex items-center justify-center">
            <form method="get" action="{{ route('faq.index') }}" onsubmit="return TextFormClear()">
                <div class="mx-auto flex items-center xl:justify-center space-x-2">
                    <input class="text-sm w-48" type="text" id="key_name" name="key_name" value="{{ $request->has('key_name')? $request->key_name : $search_msg }}" onfocus="TextFormControl(this, '{{ $search_msg }}', 1)" onfocusout="TextFormControl(this, '{{ $search_msg }}', 0)">

                    <div class="flex items-center gap-4 ml-4">
                        <x-primary-button class="ml-2 whitespace-nowrap">検索</x-primary-button>
                        <a href="{{ route('faq.index') }}?reset=1" class="text-gray-600 inline-block whitespace-nowrap">リセット</a>
                    </div>
                    <script>
                        function TextFormClear()
                        {
                            return true;
                            let el1 = document.getElementById("key_name");
                            if (el1.getAttribute('value') == '{{ $search_msg }}')
                                el1.setAttribute('value', '');
                            return true;
                        }
                        function TextFormControl(item, def_text, focus)
                        {
                            if (focus)
                            {
                                if (item.value == def_text)
                                    item.value = "";
                            }
                            else
                            {
                                if (item.value == "")
                                    item.value = def_text;
                            }
                        }
                    </script>
                </div>
            </form>
            </div>

            <div class="mt-3 bg-white shadow-sm sm:rounded-lg p-3 sm:p-6">
                <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 pb-0">
                @include('questions.part')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
