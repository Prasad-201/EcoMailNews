<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StockPriceService;

class StockPriceController extends Controller
{
    public function fetch(StockPriceService $stockPriceService)
    {
        $sheetAssoc = $stockPriceService->fetchSheetAssoc($this->settings->stock_price_source);
        
        $stockPriceService->store($sheetAssoc);
    }
}
