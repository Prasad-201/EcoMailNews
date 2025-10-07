<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\FeaturedType;
use App\Models\Post;
use App\Services\PostService;

class FrontController extends Controller
{
    public function index(PostService $postService)
    {
        $posts = $postService->getFrontPosts();

        $title = "Home";

        $ua = strtolower($_SERVER["HTTP_USER_AGENT"]);
        $isMob = is_numeric(strpos($ua, "mobile"));

        return view('front.index', compact('title', 'ua', 'isMob', 'posts'));
    }
}
