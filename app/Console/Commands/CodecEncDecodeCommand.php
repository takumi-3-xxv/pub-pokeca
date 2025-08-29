<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Codec;
use App\Lib\Common;

class CodecEncDecodeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:codec-enc-decode-command';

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
        $codecs = Codec::get();
        foreach ($codecs as $codec)
        {
            if ($codec->decode)
            {
                $enc = base64_decode($codec->decode);
                $enc = Common::Encode($enc);
                $enc = base64_encode($enc);
                $codec->enc_decode = $enc;

                $dec = base64_decode($codec->enc_decode);
                $dec = Common::Decode($dec);
//                echo ($codec->decode . PHP_EOL);
//                echo ($dec . PHP_EOL);
                if (base64_decode($codec->decode) == $dec)
                {
                    $codec->decode = null;
                    echo ("OK\n");
                }
                else
                    echo ("NG\n");

                $codec->update();
            }
            else
            {
                $decode = Common::Decode($codec->enc_decode);
                $decode = base64_decode($decode);
                $enc = Common::Encode($decode);
                $enc = base64_encode($enc);
                $codec->enc_decode = $enc;
                echo ($enc."\n");
                $codec->update();

            }
        }

    }
}
