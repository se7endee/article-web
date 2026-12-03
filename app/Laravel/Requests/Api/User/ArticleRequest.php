<?php

namespace App\Laravel\Requests\Api\User;

use App\Laravel\Requests\ApiRequestManager;

class ArticleRequest extends ApiRequestManager
{
    public function rules()
    {
        $rules = [
            'title' => "required|max:255|regex:/^[A-Za-z0-9'-. \s]+$/",
            'content' => 'required|string|max:1024',
        ];

        if ($this->get('article_data')) {
            $rules['image'] = "nullable|mimes:jpeg,jpg,png|max:5000";
        } else {
            $rules['image'] = "required|mimes:jpeg,jpg,png|max:5000";
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required'    => "Article Title is required.",
            'title.regex' => "Invalid article title.",
            'content.required'    => "Article Content is required.",
            'image.mimes' => "Invalid image format.",
        ];
    }
}
