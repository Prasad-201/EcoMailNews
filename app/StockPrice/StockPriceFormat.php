<?php

namespace App\StockPrice;

use App\Models\StockPrice;

class StockPriceFormat
{
    public $current;
    public $past;
    public $difference;
    public $sign;

    public function __construct(StockPrice $current, StockPrice $past)
    {
        $this->current = number_format($current->price, 2, '.', ',');
        $this->past = number_format($past->price, 2, '.', ',');
        $this->difference = $current->price - $past->price;

        if($this->difference > 0.0001) $this->sign = '+';
        else if($this->difference < -0.0001) $this->sign = '-';
        else $this->sign = '+';

        $this->difference = number_format(abs($this->difference), 2, '.', ',');
    }
}