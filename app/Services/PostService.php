<?php

namespace App\Services;

use App\Models\Category;
use App\Models\FeaturedType;
use App\Models\Post;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class PostService {

    private $slugIds;
    private $settings;

    public function __construct()
    {
        $this->slugIds = FeaturedType::slugIds();
        $this->settings = SystemSetting::first();
    }
    
    public function getAllPosts($category = null, $author = null)
    {
        if($category)
        {
            return $category->posts()
                ->with('status')
                ->whereRelation('status', 'slug', 'approved')
                ->get();
        }

        if($author)
        {
            return $author->posts->filter(function ($post) {
                return $post->featuredType->slug != 'blog' && $post->status_id = $this->settings->defaultPostStatus->id;
            });
        }
    }
    
    public function getFeaturedPost($category = null, $author = null)
    {
        if($category)
        {
            $approvedFeaturedPosts = $category->posts()
                    ->whereRelation('featuredType', 'slug', 'cover')
                    ->whereRelation('status', 'slug', 'approved')
                    ->get();

            return $approvedFeaturedPosts;
        }

        if($author)
        {
            $author->posts->filter(function ($post) {
                return $post->featuredType->slug == 'cover' && $post->status_id = $this->settings->defaultPostStatus->id;
            });
        }
        
        return FeaturedType::find($this->slugIds['cover'])->posts()->with('status')->whereRelation('status', 'slug', 'approved')->latest()->first();
    }
    
    public function getBlogPosts($category = null, $author = null)
    {
        if($author){
            return $author->posts->filter(function ($post) {
                return $post->featuredType->slug == 'blog' && $post->status_id = $this->settings->defaultPostStatus->id;
            });
        }

        return FeaturedType::find($this->slugIds['blog'])->posts()->with('status')->whereRelation('status', 'slug', 'approved')->latest()->limit(8)->get();
    }

    public function getSecondFeaturedPosts($category = null, $author = null)
    {
        return FeaturedType::find($this->slugIds['second'])->posts()->with('status')->whereRelation('status', 'slug', 'approved')->latest()->limit(2)->get();
    }

    public function getThirdPosts($category = null, $author = null)
    {
        return FeaturedType::find($this->slugIds['third'])->posts()->with('status')->whereRelation('status', 'slug', 'approved')->latest()->limit(6)->get();
    }

    public function getNewPosts($category = null, $author = null)
    {
        return FeaturedType::find($this->slugIds['new'])->posts()->with('status')->whereRelation('status', 'slug', 'approved')->latest()->limit(2)->get();
    }

    public function getBottomPosts($category = null, $author = null)
    {
        if($category)
        {
            return $category->posts()
                ->whereRelation('featuredType', 'slug', 'bottom')
                ->whereRelation('status', 'slug', 'approved')
                ->get();
        }

        if($author)
        {
            $bottomPosts = $author->posts->filter(function ($post) {
                return $post->featuredType->slug == 'bottom' && $post->status_id = $this->settings->defaultPostStatus->id;
            });

            return $bottomPosts;
        }

        return FeaturedType::find($this->slugIds['bottom'])->posts()->with('status')->whereRelation('status', 'slug', 'approved')->latest()->limit(15)->get();
    }
    
    public function getFrontPosts() 
    {
        $posts = array();

        $posts['blogPosts'] = $this->getBlogPosts();

        $posts['featuredPost'] = $this->getFeaturedPost();

        $posts['secondFeaturedPosts'] = $this->getSecondFeaturedPosts();

        $posts['thirdFeaturedPosts'] = $this->getThirdPosts();

        $posts['newPosts'] = $this->getNewPosts();

        $posts['bottomFeaturedPosts'] = $this->getBottomPosts();

        return $posts;
    }

    public function getPostsByAuthor(User $author) 
    {
        $posts = array();

        $posts['all'] = $this->getAllPosts(null, $author);

        $posts['featuredPosts'] = $this->getFeaturedPost(null, $author);

        $posts['bottomFeaturedPosts'] = $this->getBottomPosts(null, $author);

        $posts['blogPosts'] = $this->getBlogPosts(null, $author);

        return $posts;
    }

    public function getPostsByCategory(Category $category) 
    {
        $posts = array();

        $posts['all'] = $this->getAllPosts($category, null);

        $posts['featuredPosts'] = $this->getFeaturedPost($category, null);
        
        $posts['bottomFeaturedPosts'] = $this->getBottomPosts($category, null);

        $posts['blogPosts'] = $this->getBlogPosts($category, null);

        return $posts;
    }

    public function getPostsForPostDetails(Post $post) 
    {
        $posts = array();

        $posts['photolessPosts'] = $this->getBlogPosts();
        $posts['thirdPosts'] = $this->getThirdPosts();
        $posts['bottomPosts'] = $this->getBottomPosts();

        return $posts;
    }
}