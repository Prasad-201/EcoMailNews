<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, Sluggable;

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->subcategories()->update([
                'is_root' => 1,
                'parent_id' => 0,
            ]);
        });
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // 'id',
        'name',
        'link',
        'type',
        'order_by',
        'is_root',
        // 'parent_id',
        'avatar',
        'slug',
        'description',
        'short_description',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['name'],
            ],
        ];
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id')->where('is_root', 0)->orderBy('order_by');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function parentLink($node)
    {
        if(!$node) return "/";
        if($node->is_root) return $node->name;
        return $this->parentLink($node->parent) . '/'. $node->name;
    }

    public function getLinkAttribute()
    {
        return $this->parentLink($this);
    }

    public function getCategoryAttribute()
    {
        return $this->name;
    }

}
