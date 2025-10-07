<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $pageExists = Storage::disk('local')->exists('pages/about.html');
        if(!$pageExists) {
            Storage::disk('local')->put('pages/about.html', '');
        }
        $page = Storage::get('pages/about.html');
        return view('admin.pages.about', compact('page'));
    }

    public function update(Request $request) 
    {
        $saved = Storage::disk('local')->put('pages/about.html', $request->content);
        return $saved ? 1 : 0;
    }
}
