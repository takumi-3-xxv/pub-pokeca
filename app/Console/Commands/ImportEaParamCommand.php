<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\EaParam;
use App\Lib\Common;

class ImportEaParamCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-ea-param-command';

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
        if (EaParam::count() == 0)
        {
            $eaparams = DB::table('eaparams')->get();
            foreach ($eaparams as $eaparam)
            {
        
                $ea_param = EaParam::create([
                    'ea_name'       => $eaparam->EAname,
                    'product_key'   => $eaparam->EAname,
                    'company_id'    => null,
                    'ea_status_id'  => 3,
                    'platform_id'   => 1,
                ]);
                $ea_param->order = $ea_param->id;
        
                $params = '';
                for ($i=0; $i<=31; $i++)
                {
                    $param = sprintf('param%02d', $i);
                    $params .= ',' . $eaparam->$param;
                }
                $params = ltrim($params, ",");
    
                if (env('ENCODE_EA_PARAM'))
                {
                    $enc_params = Common::Encode($params);
                    $ea_param->params = $enc_params;
                }
                else
                {
                    $ea_param->params = $params;
                }
                $ea_param->update();
            }
        }
    }
}
