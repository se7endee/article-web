<?php

namespace App\Laravel\Requests\Backoffice;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class AuthenticateRequest extends FormRequest
{

    public function rules()
    {
        $rules = [
            'username' => 'required|max:255',
            'password' => 'required|string|min:8',
        ];

        return $rules;
    }

    public function messages()
    {

        return [
            'username.required' => 'Username is required.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
        ];
    }
}
