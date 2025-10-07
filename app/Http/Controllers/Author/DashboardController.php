<?php

namespace App\Http\Controllers\Author;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request) {
        $userId = auth()->user()->id;
        $user = User::findOrFail($userId);
        $categoriesCount = Category::count();
        $postsCount = auth()->user()->posts->count();
        return view('author.index', compact('user', 'categoriesCount', 'postsCount'));
    }
}
