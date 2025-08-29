@if ($tutorials->count()>0)
<script>
    let flag = false;
    function ButtonClicked0(idx)
    {
        flag = true;
        let el_btn_finished = document.getElementById('tutorial-button-finished-'+idx);
        let el_btn_reset = document.getElementById('tutorial-button-reset-'+idx);
        let el_clr = document.getElementById('tutorial-clear-'+idx);
        let el_txt = document.getElementById('tutorial-text-'+idx);
        if (el_btn_finished.style.getPropertyValue('display') == 'none')
        {
            el_btn_reset.style.setProperty('display', 'none');
            el_clr.style.setProperty('display', 'none');
        }
        else
        {
            el_btn_reset.style.setProperty('display', 'flex');
            el_btn_finished.style.setProperty('display', 'none');
            el_clr.style.setProperty('display', 'flex');
            el_txt.style.setProperty('display', 'none');
        }
    }
    function TitleClicked(idx)
    {
        if (flag)   // ButtonClicked()が呼ばれるときに、TitleClicked()も直後に呼ばれるので、そのキャンセル
        {
            flag = false;
            return;
        }
        let el_btn_finished = document.getElementById('tutorial-button-finished-'+idx);
        let el_btn_reset = document.getElementById('tutorial-button-reset-'+idx);
        let el_clr = document.getElementById('tutorial-clear-'+idx);
        let el_txt = document.getElementById('tutorial-text-'+idx);
        if (el_btn_reset.style.getPropertyValue('display') == 'none')
        {
            if (el_txt.style.getPropertyValue('display') == 'none')
            {
                el_btn_finished.style.setProperty('display', 'block');
                el_txt.style.setProperty('display', 'block');
            }
            else
            {
                el_btn_finished.style.setProperty('display', 'none');
                el_txt.style.setProperty('display', 'none');
            }
        }
    }

    function ToggleTutorialFinished(idx)
    {
        // 1. PHP(Server-Side)に渡したいデータ
        const parameter = {
            idx:  idx,
        };

        let xhr = new XMLHttpRequest();
        xhr.open('POST', '<?php echo(route('tutorial.status_js')) ?>', true);
        xhr.responseType = 'json'; //JSON形式で取得
        xhr.addEventListener('load', function(event) {
            for (let i=0; i < <?php echo($tutorials->count()); ?>; i++)
            {
                let el_btn_finished = document.getElementById('tutorial-button-finished-'+i);
                let el_btn_reset = document.getElementById('tutorial-button-reset-'+i);
                let el_clr = document.getElementById('tutorial-clear-'+i);
                let el_txt = document.getElementById('tutorial-text-'+i);
                if (xhr.response.statuses[i] == '1')
                {
                    // [CLEAR]と[元に戻す]を表示、説明を非表示
                    el_btn_reset.style.setProperty('display', 'flex');
                    el_btn_finished.style.setProperty('display', 'none');
                    el_clr.style.setProperty('display', 'flex');
                    el_txt.style.setProperty('display', 'none');
                }
                else
                {
                    // [CLEAR]と[元に戻す]を非表示
                    el_btn_reset.style.setProperty('display', 'none');
                    el_clr.style.setProperty('display', 'none');
                }
            }
        });

        let fd = new FormData();
        fd.append("idx", idx);
        xhr.send(fd);

        
        return false;
    }

    function ButtonClicked(idx)
    {
        return ToggleTutorialFinished(idx);
    }

    function GetTutorialFinished()
    {
        ToggleTutorialFinished(-1);
    }
</script>

<div class="px-3 py-6 sm:px-8 sm:py-8 bg-white shadow sm:rounded-lg" style="margin-top:0;">
    <div class="max-w-xl space-y-8 mx-auto">
        <?php 
            $i = 0;
        ?>
        @foreach ($tutorials as $tutorial)
            <div>
                <div class="tutorial-title-{{ $i }} relative mb-2 shadow rounded-lg hover:cursor-pointer" onclick="javascript:TitleClicked(<?php echo($i); ?>)">
                    <img src="{{ url('images/quest0'.str($i+1).'.png?') }}">
                    <div id="tutorial-clear-{{ $i }}" class="absolute justify-center items-center w-full h-full text-lg text-red-600" style="display:none; top:0px; left:0px; transform:rotate(0deg);"><img src="{{ url('images/clear.png') }}" style="height:98%"></div>
                    <div id="tutorial-button-finished-{{ $i }}" style="display:none; padding:1.8% 0; left:84%; top:20%; width:14%" class="absolute hover:cursor-pointer" onclick="javascript:ButtonClicked(<?php echo($i); ?>)">
                        <img src="{{ url('images/quest-finished.png') }}">
                    </div>
                    <div id="tutorial-button-reset-{{ $i }}" style="display:none; padding:1.8% 0; left:84%; top:20%; width:14%" class="absolute hover:cursor-pointer" onclick="javascript:ButtonClicked(<?php echo($i); ?>)">
                        <img src="{{ url('images/quest-reset.png') }}">
                    </div>
                </div>
                <div id="tutorial-text-{{ $i++ }}" class="hidden px-2 sm:px-4 py-2 bg-yellow-100 shadow rounded-lg" style="display:none">
                    <div class="max-w-lg">
                        <?php echo(str_replace("\n", "<BR>", $tutorial->text)) ?>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
<script>
    GetTutorialFinished();
</script>
@else
<div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
    <div class="max-w-xl">
        登録がありません
    </div>
</div>
@endif
