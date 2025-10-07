<?php

namespace App\StockPrice;

class StockPriceForFront
{
    public ?StockPriceFormat $sensex = null;
    public ?StockPriceFormat $usdToInr = null;
    public ?StockPriceFormat $nasdaq = null;
    public ?StockPriceFormat $nifty = null;
}