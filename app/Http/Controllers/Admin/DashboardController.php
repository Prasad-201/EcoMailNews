<?php

namespace App\Http\Controllers\Admin;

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
        $postsCount = Post::count();
        return view('admin.index', compact('user', 'categoriesCount', 'postsCount'));
    }
}
