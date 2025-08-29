<?php

namespace App\Console\Commands;

use App\Models\Card;
use App\Mail\DisconnectAlertMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DisconnectAlertCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:disconnect-alert-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        Log::debug('DisconnectAlertCommand()');

        // 34時間以上間があいていたらアラート
        $forward = Card::OrderBy('updated_at', 'desc')->first();
        if (Carbon::now()->diffInSeconds($forward->updated_at) > 60*60*34)
        {
            Log::debug('買取価格スクレイピングPythonとの接続が切れました。');

            Mail::to(config('mail.notify.address'))
            ->send(new DisconnectAlertMail("買取価格スクレイピングPythonとの接続が切れました。", $forward->updated_at));
        }
    }
}
