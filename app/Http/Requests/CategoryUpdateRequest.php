<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'id' => 'numeric',
            'name' => ['string', 'max:255'],
            'parent_id' => 'nullable|numeric',
            'avatar' => 'nullable|image',
            'slug' => 'nullable|string',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'avatar' => $this->img,
        ]);
    }
}
