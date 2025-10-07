<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Services\PostService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($params = null, PostService $postService)
    {
        if($params)
        {
            $params = explode('/', $params);

            $category = null;

            foreach($params as $param) {

                if(!$category) {
                    $category = Category::where('slug', $param)->first();
                }
                else {
                    $category = Category::where('parent_id', $category->id)
                        ->where('slug', $param)
                        ->first();
                }
                if(!$category) abort(404);
            }
            
            $posts = $postService->getPostsByCategory($category);
            
            return view('front.categories.show', compact('category', 'posts'));
        }
        else abort(404);
    }

    public function showCopiedFromAuthorController(PostService $postService, $slug)
    {
        $author = User::where('slug', $slug)->first();

        $posts = $postService->getPostsByAuthor($author);

        return view('front.authors.show', compact('author', 'posts'));
    }
}
