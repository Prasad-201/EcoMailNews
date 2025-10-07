<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, Sluggable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'writes_on',
        'title',
        'slug',
        'description',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['firstname', 'lastname'],
            ],
        ];
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class, 'author_id')->latest();
    }

    public function getNameAttribute()
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    public function getRedirectRouteName()
    {
        switch($this->type):
            case 1: return 'admin.index';
            case 2: return 'author.index';
            case 3: return 'front.dashboard';
        endswitch;
        return 'front.dashboard';
    }
    
    protected function slug(): Attribute
    {
        $val = Attribute::make(
            get: function ($value) {
                
                if(!($value)) {
                    $cleanFullname = str_replace(' ', '-', $this->firstname . '-' . $this->lastname);
                    
                    $cleanFullname = preg_replace('/[^A-Za-z0-9\-]/', '', $cleanFullname);
                    
                    $cleanFullname = preg_replace('/-+/', '-', $cleanFullname); // Replaces multiple hyphens with single one.
                    $newSlug = SlugService::createSlug(Post::class, 'slug', $cleanFullname);
                    Post::where('id', $this->id)->update(['slug' => $newSlug]);
                    return $newSlug;
                }
                else {
                    $cleanFullname = str_replace(' ', '-', $value);
                    
                    $cleanFullname = preg_replace('/[^A-Za-z0-9\-]/', '', $cleanFullname);
                    
                    $cleanFullname = preg_replace('/-+/', '-', $cleanFullname); // Replaces multiple hyphens with single one.
                    if($value != $cleanFullname)
                    {
                        $newSlug = SlugService::createSlug(Post::class, 'slug', $cleanFullname);
                        Post::where('id', $this->id)->update(['slug' => $newSlug]);
                    }
                    return $value;
                }
            },
        );
        return $val;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
