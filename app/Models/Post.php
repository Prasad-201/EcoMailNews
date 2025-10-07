<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Sluggable;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Post extends Model
{
    use HasFactory, Sluggable;

    protected $appends = ['time_ago'];

    protected $fillable = [
        'title',
        'subtitle',
        'content_type',
        'body',
        'slug',
        'category_id',
        'author_id',
        'status_id',
        'meta_keywords',
        'meta_description',
        'featured_type_id',
        'owner',
        'owner_url',
        'source',
        'source_url',
        'license',
        'license_url',
        'citation',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class);
    }

    public function featuredType()
    {
        return $this->belongsTo(FeaturedType::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function previous()
    {
        return $this->belongsTo(Post::class, 'previous_id');
    }

    public function next()
    {
        return $this->hasOne(Post::class, 'previous_id');
    }

    public function getTimeAgoAttribute()
    {
        if(!$this->created_at) return "";
        
        $time_difference = $this->created_at->diffInSeconds(Carbon::now());

        if( $time_difference < 1 ) { return 'less than 1 second ago'; }

        $condition = array( 12 * 30 * 24 * 60 * 60 =>  'year',
                    30 * 24 * 60 * 60       =>  'month',
                    24 * 60 * 60            =>  'day',
                    60 * 60                 =>  'hour',
                    60                      =>  'minute',
                    1                       =>  'second'
        );

        foreach( $condition as $secs => $str )
        {
            $d = $time_difference / $secs;

            if( $d >= 1 )
            {
                $t = round( $d );
                return ' ' . $t . ' ' . $str . ( $t > 1 ? 's' : '' ) . ' ago';
            }
        }
    }
    
    public function getBodyTrimmedAttribute()
    {
        return Str::limit($this->body, 200, '...');
    }
    
    public function getBodyShorterAttribute()
    {
        if($this->content_type == 'editorjs')
        {
            $content = json_decode($this->body);
            $contentHTML = "";
            foreach($content->blocks as $block)
            {
                switch ($block->type) {
                    case 'paragraph':
                        $contentHTML .= '<p>' . $block->data->text . '</p>';
                        break;
                    
                    case 'header':
                        $contentHTML .= '<h'. $block->data->level .'>' . $block->data->text . '</h'. $block->data->level .'>';
                        break;
    
                    case 'raw':
                        $contentHTML .= $block->data->contentHTML;
                        break;
    
                    case 'list':
                        $listType = ($block->data->style == 'ordered') ? 'ol' : 'ul';
                        $contentHTML .= '<' . $listType . '>';
                        foreach($block->data->items as $item) {
                            $contentHTML .= '<li>' . $item . '</li>';
                        }
                        $contentHTML .= '</' . $listType . '>';
                        break;
                    
                    case 'code':
                        $contentHTML .= '<pre><code class="language-'. $block->data->lang .'">'. $block->data->code .'</code></pre>';
                        break;
                    
                    // case 'image':
                    //     $contentHTML .= '<div class="img_pnl"><img src="'. $block->data->file->url .'" /></div>';
                    //     break;
                    
                    default:
                        break;
                }
            }
            return $contentHTML;
        }
        else return Str::limit($this->body, 150, '...');
    }
    
    protected function slug(): Attribute
    {
        $val = Attribute::make(
            get: function ($value) {
                
                if(!($value)) {
                    $cleanTitle = str_replace(' ', '-', $this->title);
                    
                    $cleanTitle = preg_replace('/[^A-Za-z0-9\-]/', '', $cleanTitle);
                    
                    $cleanTitle = preg_replace('/-+/', '-', $cleanTitle); // Replaces multiple hyphens with single one.
                    $newSlug = SlugService::createSlug(Post::class, 'slug', $cleanTitle);
                    Post::where('id', $this->id)->update(['slug' => $newSlug]);
                    return $newSlug;
                }
                else {
                    $cleanTitle = str_replace(' ', '-', $value);
                    
                    $cleanTitle = preg_replace('/[^A-Za-z0-9\-]/', '', $cleanTitle);
                    
                    $cleanTitle = preg_replace('/-+/', '-', $cleanTitle); // Replaces multiple hyphens with single one.
                    if($value != $cleanTitle)
                    {
                        $newSlug = SlugService::createSlug(Post::class, 'slug', $cleanTitle);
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
