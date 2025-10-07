<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Services\PostService;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = auth()->user()->posts;

        return view('author.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('author.posts.create', compact('categories'));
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
        
		if(!$validated['no_cover_image'])
        {
            $path = $validated['banner_img']->store('public/posts/images');
            if($path){
                $newPost->banner_img = str_replace("public","",$path);
            }
		}
        
        $newPost->status_id = $this->settings->defaultPostStatus->id;
        $saved = $newPost->save();

		if($saved)
        {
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
        if($post->author->id !== auth()->user()->id) abort(403);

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
        $categories = Category::orderBy('name')->get();

        return view('author.posts.edit', compact('categories', 'post'));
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

        $newPost = Post::where('slug', $slug)->firstOrFail();
        $newPost->fill($request->safe()->except(['banner_img', 'author_id']));
        
		if(!$validated['no_cover_image'] && $validated['banner_img'])
        {
            $path = $validated['banner_img']->store('public/posts/images');
            if($path){
                $newPost->banner_img = str_replace("public","",$path);
            }
		}
        
        $newPost->status_id = $this->settings->defaultPostStatus->id;
        $updated = $newPost->update();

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
    
}
