<?php
    $i = 0;
?>
<x-app-layout>
    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="mt-6 py-12 bg-white shadow-sm sm:rounded-lg">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
                    @foreach ($policies as $policy)
                        @if ($policy->title)
                            @if ($i++ == 0)
                                <div class="font-bold text-2xl">{{ $policy->title }}</div>
                            @else
                                <div class="font-bold text-lg pt-6">{{ $policy->title }}</div>
                            @endif
                        @endif
                        <div class="mt-6">
                            <?php echo(str_replace("\n", "<br>", str_replace("\r", "", $policy->text))) ?>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
