<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'content_type' => 'required|string',
            'body' => 'required|string',
            'slug' => 'required|string',
            'category_id' => 'required|exists:App\Models\Category,id',
            'author_id' => 'required|exists:App\Models\User,id',
            'tags' => 'required|array',
            'meta_keywords' => 'nullable|string',
            'featured_type_id' => 'required|exists:App\Models\FeaturedType,id',
            'no_cover_image' => 'required|boolean',
            'banner_img' => [
                Rule::requiredIf(function () {
                    if($this->no_cover_image) return false;
                    if($this->isMethod('post')) return true;
                    if($this->isMethod('put') && !Post::select('banner_img')->where('slug',$this->route('post'))->first()->banner_img) return true;
                    return false;
                }),
                'nullable',
                'image',
            ],
            'owner' => 'nullable|string',
            'owner_url' => 'nullable|string',
            'source' => 'nullable|string',
            'source_url' => 'nullable|string',
            'license' => 'nullable|string',
            'license_url' => 'nullable|string',
            'citation' => 'nullable|string',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $cleanTitle = str_replace(' ', '-', $this->title);
        
        $cleanTitle = preg_replace('/[^A-Za-z0-9\-]/', '', $cleanTitle);
        
        $cleanTitle = preg_replace('/-+/', '-', $cleanTitle); // Replaces multiple hyphens with single one.
        
        $slug = SlugService::createSlug(Post::class, 'slug', $cleanTitle);

        $this->merge([
            'slug' => $slug,
            'featured_type_id' => $this->featured_type,
            'no_cover_image' => (boolean) $this->no_cover_image,
            'banner_img' => $this->img,
            'author_id' => auth()->user()->id,
            'meta_keywords' => implode(',',$this->tags),
        ]);
    }
}
