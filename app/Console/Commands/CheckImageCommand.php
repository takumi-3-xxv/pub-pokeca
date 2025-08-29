<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Card;

class CheckImageCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-image-command';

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
        $cards = Card::whereNull('deleted_at')->whereNotNull('ImgFile')->get();
        foreach ($cards as $card)
        {
            echo($card->ImgFile."\n");
            try
            {
                list($width, $height, $type, $attr) = getimagesize('public/storage/images/cards/' . $card->ImgFile);
                $card->ImgWidth = $width;
                $card->ImgHeight = $height;
                if ($width)
                {
                    $card->ImgAspectRatio = $height/$width;
                    $card->update();
                }
            }
            catch (Exception $ex)
            {
                continue;
            }
        }
    }
}
