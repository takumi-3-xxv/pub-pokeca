<footer style="background-color: #FBDB14;">
    <div class="max-w-6xl mt-3 pl-3 pt-6 pb-3 mx-auto text-sm">
        <ul class="space-y-2">
            <li>
            <a href="{{ route('privacy.index') }}" class="text-black hover:text-black">プライバシーポリシー</a>
            </li>
            <li>
            <a href="{{ route('cookie.index') }}" class="text-black hover:text-black">クッキーポリシー</a>
            </li>
            <li>
                <a href="{{ route('faq.index') }}" class="text-black hover:text-black">よくあるご質問</a>
            </li>
        </ul>
    </div>
    <a href="{{ route('top') }}"><x-application-logo class="block mx-auto h-14 w-auto fill-current text-gray-800" /></a>
    <div class="flex justify-center mx-auto mt-3 pb-3 text-xs">&copy;2024. PokeTen</div>
</footer>
