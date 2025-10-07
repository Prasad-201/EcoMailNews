<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeaturedType extends Model
{
    use HasFactory;

    public static function slugIds()
    {
        $slugIds = collect();
        $featuredTypes = FeaturedType::all(['id', 'name', 'slug']);
        foreach($featuredTypes as $featuredType){
            $slugIds[$featuredType->slug] = $featuredType->id;
        }
        return $slugIds;
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
