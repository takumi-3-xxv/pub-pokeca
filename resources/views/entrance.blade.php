<x-guest-layout>
<style>
    .entrance {
        color: #48f;
    }
</style>
    <div class="my-3 mx-auto max-w-xs">
        <div>
            初めての方:
            <div class="ml-6 mt-1">
                →<a href="https://lp.poketentcg.com" class="entrance">PokeTen紹介ページへ</a>
            </div>
        </div>

        <div class="mt-6 mx-auto">
            PokeTenユーザーの方:
            <div class="ml-6 mt-1">
                →<a href="{{ route('login') }}" class="entrance">ログインページへ</a>
            </div>
        </div>
    </div>
</x-guest-layout>
