<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryUpdateRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rootCategories = Category::where('is_root', 1)->orderBy('order_by')->get();

        return view('admin.categories.index', compact('rootCategories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $name = $request->input('name');
        $is_root = $request->input('is_root', 0);
        $parent_id = $request->input('parent_id');

        if(isset($is_root) && $is_root == 1){
            $is_root = 1;
            $parent_id=0;
        }else{
            $is_root=0;
            $parent_id = $parent_id ?? 0;
        }

        $last_cat = Category::orderBy('order_by', 'desc')->first();
        $order_by = $last_cat ? $last_cat->order_by + 1 : 0;

        $category = new Category;
        $category->name = $name;
        $category->is_root = $is_root;
        $category->order_by = $order_by;
        $category->parent_id = $parent_id;
        $category->link = '';
        $category->save();
        if($category->id){
            $slug = strtolower(str_replace(array('.',' '), '_', $category->name));
            $link = "index.php?page=list&c=" .$slug. "&cid=" . md5($category->id);
            $category->update(['link' => $link]);
        }

        return response()->json(['message'=>'Category Added']);
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $category = Category::find($id);
        $allCategories = Category::all();
        $parentCategoryCandidates = array();

        foreach($allCategories as $tempCategory)
        {
            $tempCandidate = $tempCategory;
            $isCandidate = true;
            while(true) {
                if($tempCategory->id == $category->id) {
                    $isCandidate = false;
                    break;
                }
                if($tempCategory->is_root || !$tempCategory->parent_id || $tempCategory->id == $tempCategory->parent->id) break;
                $tempCategory = $tempCategory->parent;
            }
            if($isCandidate) $parentCategoryCandidates[] = $tempCandidate;
        }

        if($request->ajax()) 
        {
            return view('admin.categories.edit', compact('category', 'allCategories'));
        }

        return view('admin.categories.edit', compact('category', 'allCategories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryUpdateRequest $request)
    {
        $validated = $request->validated();
        $category = Category::find($validated['id']);

        $category->fill($validated);

        if(isset($validated['parent_id']) && $validated['parent_id']) {
            $category->parent_id = $validated['parent_id'];
            $category->is_root = 0;
        }
        else {
            $category->parent_id = 0;
            $category->is_root = 1;
        }

        if($validated['avatar']) 
        {
            $path = $validated['avatar']->store('public/categories/images');
            if($path){
                $category->avatar = str_replace("public","",$path);
            }
        }

        $updated = $category->save();

        if($request->ajax()) 
        {
            if($updated)    return 1;
            return 0;
        }
        
        if($updated) {
            return Redirect::route('admin.profile.edit', auth()->user()->slug)->with('status', 'profile-updated');
        }
        else {
            return Redirect::route('admin.profile.edit', auth()->user()->slug)->with('status', 'profile-update-failed');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $defaultCategory = Category::find($this->settings->default_category);

        if($defaultCategory && ($defaultCategory->id == $request->id)) 
        {
            return response()->json(['error' => "Default category cannot be deleted."], 400);
        }

        if(Post::where('category_id', $request->id)->exists())
        {
            if(!$defaultCategory) 
            {
                return response()->json(['error' => "There is no default category set."], 400);
            }

            $postsMoved = Post::where('category_id', $request->id)
                ->update(['category_id' => $this->settings->default_category]);

            if($postsMoved) 
            {
                Category::destroy($request->input('id'));
                return response()->json(['success' => "Category deleted successfully and its posts have been moved to the default category."], 200);
            }
            else
            {
                return response()->json(['error' => "Moving categories to the default category failed."], 400);
            }
        }
        else
        {
            Category::destroy($request->input('id'));
            return response()->json(['success' => "Category deleted successfully"], 200);
        }
    }

	function storeOrder(Request $request) {
		foreach ($request->ids as $priority => $id) {
			$update = Category::where('id', $id)->update(['order_by' => $priority]);
		}
		return 1;
	}
}
