<?php

namespace App\Laravel\Requests\Backoffice\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class FaqRequest extends FormRequest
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
            'title.required' => 'Question field is required.',
            'content.required' => 'Answer field is required.',


        ];
    }
}
