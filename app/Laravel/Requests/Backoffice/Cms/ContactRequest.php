<?php

namespace App\Laravel\Requests\Backoffice\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class ContactRequest extends FormRequest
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
