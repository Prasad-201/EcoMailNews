<?php

namespace App\Services;

use App\Models\StockPrice;
use App\Models\SystemSetting;
use App\StockPrice\StockPriceForFront;
use App\StockPrice\StockPriceFormat;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use \SimpleXMLElement;

class StockPriceService
{
    // function fetchSheetAssoc()
    // {
    //     $settings = SystemSetting::first();
    //     $url = $settings->stock_price_source;
    //     if(!$url) {
    //         throw new Exception("sheet url not found!");
    //     }
    //     $sheetHtml = $this->fetchSheet($url);
    //     $sheetRaw = $this->sheetHtmlToArray($sheetHtml);
    //     $sheetClean = $this->sheetRawToClean($sheetRaw);
    //     $sheetAssoc = $this->sheetCleanToAssoc($sheetClean);
    //     return $sheetAssoc;
    // }
    
    // function fetchSheet($url) 
    // {
    //     $response = Http::get($url);

    //     if($response->successful()) {
    //         return $response->body();
    //     }
    //     else {
    //         return null;
    //     }
    // }

    // function sheetHtmlToArray($sheet)
    // {
    //     preg_match('/(<table[^>]+>)(.+)(<\/table>)/', $sheet, $matches);
    //     $data = $matches['0'];

    //     $cells_xml = new SimpleXMLElement($data);
    //     $cells_json = json_encode($cells_xml);
    //     $cells = json_decode($cells_json, TRUE);

    //     return $cells;
    // }

    // function sheetRawToClean($cells) {
    //     $array = array();
        
    //     if ( is_array($cells) ) {
    //         foreach ($cells['tbody']['tr'] as $row => $row_data) {
    //             foreach ($row_data['td'] as $column_index => $cell) {
    //                 if (!is_array($cell)) {
    //                     $array[($row + 1)][$column_index] = $cell;
    //                 }
    //                 elseif (isset($cell['div'])) {
    //                     $array[($row + 1)][$column_index] = $cell['div'];
    //                 }
    //             }
    //         }
    //     }
        
    //     return $array;
    // }

    // function sheetCleanToAssoc($sheets)
    // {
    //     $array = array();
    //     $fields = array();
    //     $iteration = 0;
    //     foreach($sheets as $sheet) {

    //         if($iteration == 0) {
    //             $fields = $sheet;
    //             $fields[] = 'created_at';
    //             $fields[] = 'updated_at';
    //         }
    //         else {
    //             foreach($sheet as $key => $value) {
    //                 if($fields[$key] == 'price') $value = (double) str_replace(',', '', $value);
    //                 $array[$iteration-1][$fields[$key]] = $value;
    //                 $array[$iteration-1]['created_at'] = Carbon::now();
    //                 $array[$iteration-1]['updated_at'] = Carbon::now();
    //             }
    //         }
    //         $iteration++;
    //     }

    //     return $array;
    // }

    // function store($sheets)
    // {
    //     array_splice($sheets, 4);
    //     $isStored = StockPrice::insert($sheets);
    //     return $isStored;
    // }

    // function deleteOlder()
    // {
    //     $keepFrom = Carbon::now()->subDays(7);
    //     $isDeleted = StockPrice::where('created_at', '<=', $keepFrom)->delete();
    //     return $isDeleted;
    // }

    // function getPricesForFront(): StockPriceForFront
    // {
    //     $yesterday = date("Y-m-d", strtotime( '-1 days' ));

    //     $sensexCurrent = StockPrice::where('stock', 'sensex')->latest()->first();
    //     $sensexPast = StockPrice::where('stock', 'sensex')
    //                         ->where('price', '!=', $sensexCurrent->price)
    //                         ->whereDate('created_at', '<=', $yesterday)
    //                         ->latest()
    //                         ->first();

    //     $usdToInrCurrent = StockPrice::where('stock', 'usd_to_inr')->latest()->first();
    //     $usdToInrPast = StockPrice::where('stock', 'usd_to_inr')
    //                         ->where('price', '!=', $usdToInrCurrent->price)
    //                         ->whereDate('created_at', '<=', $yesterday)
    //                         ->latest()
    //                         ->first();

    //     $nasdaqCurrent = StockPrice::where('stock', 'nasdaq')->latest()->first();
    //     $nasdaqPast = StockPrice::where('stock', 'nasdaq')
    //                         ->whereDate('created_at', '<=', $yesterday)
    //                         ->where('price', '!=', $nasdaqCurrent->price)
    //                         ->latest()
    //                         ->first();

    //     $niftyCurrent = StockPrice::where('stock', 'nifty')->latest()->first();
    //     $niftyPast = StockPrice::where('stock', 'nifty')
    //                         ->whereDate('created_at', '<=', $yesterday)
    //                         ->where('price', '!=', $niftyCurrent->price)
    //                         ->latest()
    //                         ->first();
                            
    //     $stockPriceForFront = new StockPriceForFront;
        
    //     if($sensexCurrent && $sensexPast) $stockPriceForFront->sensex = new StockPriceFormat($sensexCurrent, $sensexPast);
    //     if($usdToInrCurrent && $usdToInrPast) $stockPriceForFront->usdToInr = new StockPriceFormat($usdToInrCurrent, $usdToInrPast);
    //     if($nasdaqCurrent && $nasdaqPast) $stockPriceForFront->nasdaq = new StockPriceFormat($nasdaqCurrent, $nasdaqPast);
    //     if($niftyCurrent && $niftyPast) $stockPriceForFront->nifty = new StockPriceFormat($niftyCurrent, $niftyPast);

    //     return $stockPriceForFront;
    // }
}