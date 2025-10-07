<?php

namespace App\Console\Commands;

use App\Services\StockPriceService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class StockPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock-price:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetching stock prices from google sheet';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $stockPrice = new StockPriceService();
            $sheet = $stockPrice->fetchSheetAssoc();
            $isStored = $stockPrice->store($sheet);
            if(!$isStored) Log::alert('fetching stock price: '. 'failed at: '. Carbon::now());
        }
        catch(Exception $exception) {
            Log::alert('fetching stock price: ' . $exception->getMessage());
        }
        return Command::SUCCESS;
    }
}
