<?php

namespace App\Laravel\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class ArticleRequest extends FormRequest
{

    public function rules()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:1024',
        ];

        if ($this->route('id')) {
            $rules['image'] = "nullable|mimes:jpeg,jpg,png|max:5000";
        } else {
            $rules['image'] = "required|mimes:jpeg,jpg,png|max:5000";
        }

        return $rules;
    }

    public function messages()
    {

        return [
            'title.required' => 'Article title is required.',
            'content.required' => 'Article content is required.',
            'image.required'   => 'Article thumbnail is required.',
            'image.mimes'      => 'Only JPG, PNG, and WEBP images are allowed.',
            'image.max' => "Maximum file size is 5MB.",

        ];
    }
}
