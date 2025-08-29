<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Account;
use App\Lib\Common;

class ImportAccountCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-account-command';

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
        if (Account::count() == 0)
        {
            $arrow_numbers = DB::table('arrow_numbers')->get();
            foreach ($arrow_numbers as $arrow_number)
            {
                Account::create([
                    'number'    => Common::EncryptForMtId($arrow_number->AccountNumber),
                    'user_name' => Common::EncryptForUserName($arrow_number->UserName),
                    'status_id' => $arrow_number->IsArrow? 3 : 4,
                    'platform_id' => 1,
                ]);
            }
        }
    }
}
