<?php

namespace App\Laravel\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class AuthenticateRequest extends FormRequest
{

    public function rules()
    {
        $rules = [
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ];

        return $rules;
    }

    public function messages()
    {

        return [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
        ];
    }
}
