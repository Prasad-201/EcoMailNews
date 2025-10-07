<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Status;
use App\Models\User;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::orderBy('firstname')->orderBy('lastname')->get();

        $posts = Post::orderByDesc('created_at')->get();

        $postStatuses = Status::all();

        return view('admin.posts.index', compact('users', 'posts', 'postStatuses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::orderBy('id')->get();

        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(PostRequest $request)
{
    $validated = $request->validated();
    
    $newPost = new Post;
    $newPost->fill($request->safe()->except(['banner_img']));
    
    if (!$validated['no_cover_image']) {
        $path = $validated['banner_img']->store('public/posts/images');
        if ($path) {
            $newPost->banner_img = str_replace("public", "", $path);
        }
    }

    // ✅ Fix here
    $newPost->status_id = $this->settings->defaultPostStatus->id ?? 1;

    $saved = $newPost->save();

    if ($saved) {
        return 1;
    }
    return 0;
}


    
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Post $post, PostService $postService)
    {
        $posts = $postService->getPostsForPostDetails($post);
        
        return view('front.posts.show', compact('post', 'posts'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Post $post)
    {
        $categories = Category::orderBy('id')->get();

        return view('admin.posts.edit', compact('categories', 'post'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PostRequest $request, $slug)
    {
        $validated = $request->validated();

        $post = Post::where('slug', $slug)->first();
        $post->fill($request->safe()->except(['banner_img', 'author_id']));
        
		if(!$validated['no_cover_image'] && $validated['banner_img'])
        {
            $path = $validated['banner_img']->store('public/posts/images');
            if($path){
                $post->banner_img = str_replace("public","",$path);
            }
		}
        
        $post->status_id = $this->settings->defaultPostStatus->id;
        
        $updated = $post->update();

		if($updated)
        {
			return 1;
		}
        return 0;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
		$delete = Post::destroy($id);
		if($delete){
			return 1;
		}
        return response('Deletion failed!', 500);
    }

    public function updateStatus(Request $request)
    {
        $post = Post::find($request->post_id);
        $post->status_id = $request->status_id;

        $updated = $post->update();
        
        if($updated) return response()->json(['message'=>'Status Updated Successfully!']);
        else return response()->json(['message' => 'Status Update Failed!'], 500);
    }
    
}
