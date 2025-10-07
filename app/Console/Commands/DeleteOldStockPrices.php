<?php

namespace App\Console\Commands;

use App\Services\StockPriceService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class DeleteOldStockPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock-price:delete-older';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete stock prices older than seven days';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $stockPrice = new StockPriceService();
            $isDeleted = $stockPrice->deleteOlder();
            if(!$isDeleted) Log::alert('deleting older stock price: '. 'failed at: '. Carbon::now());
        }
        catch(Exception $exception) {
            Log::alert('deleting older stock price: ' . $exception->getMessage());
        }
        if(!$isDeleted) Log::info('deleting older stock price: '. 'success at: '. Carbon::now());
        return Command::SUCCESS;
    }
}
