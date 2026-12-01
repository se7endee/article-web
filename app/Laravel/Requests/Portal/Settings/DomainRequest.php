<?php

namespace App\Laravel\Requests\Portal\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class DomainRequest extends FormRequest
{

    public function rules()
    {
        $rules = [
            'domain' => 'required|string',
        ];

        return $rules;
    }

    public function messages()
    {

        return [
            'domain.required' => 'Domain path is required.',
        ];
    }
}
