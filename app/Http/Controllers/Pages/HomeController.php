<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $pageExists = Storage::disk('local')->exists('pages/home.html');
        if(!$pageExists) {
            Storage::disk('local')->put('pages/home.html', '');
        }
        $page = Storage::get('pages/home.html');
        return view('admin.pages.home', compact('page'));
    }

    public function update(Request $request) 
    {
        $saved = Storage::disk('local')->put('pages/home.html', $request->content);
        return $saved ? 1 : 0;
    }
}
