<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Lib\Common;
use Carbon\Carbon;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-command';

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
        $date_time = new Carbon('2017-04-20');
        $date_time2 = new Carbon('2017-04-15');
        
        $diff = $date_time->diffInDays($date_time2);
        
        echo $diff;
    }
}
