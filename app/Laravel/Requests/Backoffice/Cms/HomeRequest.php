<?php

namespace App\Laravel\Requests\Backoffice\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class HomeRequest extends FormRequest
{

    public function rules()
    {
        $rules =  [
            'titles'   => ['required', 'array'],
            'titles.*' => ['required', 'string', 'max:255', 'regex:/^[\pL\s]+$/u'],
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'titles.required'   => 'The form data is missing.',
            'titles.array'      => 'The form data is invalid.',

            'titles.1.required' => 'Website Name is required.',
            'titles.1.string'   => 'Website Name must be text.',
            'titles.1.max'      => 'Website Name may not be longer than :max characters.',
            'titles.1.regex'    => 'Website Name may only contain letters and spaces.',

            'titles.*.required' => 'This section title is required.',
            'titles.*.string'   => 'This section title must be text.',
            'titles.*.max'      => 'This section title may not be longer than :max characters.',
            'titles.*.regex'    => 'This section title may only contain letters and spaces.',


        ];
    }
}
