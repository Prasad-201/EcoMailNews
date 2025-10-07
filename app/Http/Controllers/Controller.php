<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FeaturedType;
use App\Models\StockPrice;
use App\Models\SystemSetting;
use App\Services\StockPriceService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public $settings;
    public $categories;
    public $slugIds;
    public $featuredTypes;
    public $stockPriceForFront;

    public function __construct(StockPriceService $stockPriceService)
    {
        $this->settings = SystemSetting::first();

        $this->categories = Category::where('is_root', 1)->orderBy('order_by')->get();

        $this->slugIds = FeaturedType::slugIds();
        $this->featuredTypes = FeaturedType::all(['id', 'name']);

        // $this->stockPriceForFront = $stockPriceService->getPricesForFront();

        view()->share('settings', $this->settings);
        view()->share('categories', $this->categories);
        view()->share('featuredTypes', $this->featuredTypes);
        view()->share('featuredTypeSlugIds', $this->slugIds);
        view()->share('stockPriceForFront', $this->stockPriceForFront);
    }
}
