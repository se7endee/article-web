<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class CmsPageRequest extends ApiRequestManager
{
    public function rules()
    {
        $rules =  [
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:255',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'Section title is required.',
            'content.required' => 'Section content is required.',
        ];
    }
}
