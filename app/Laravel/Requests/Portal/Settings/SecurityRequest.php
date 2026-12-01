<?php

namespace App\Laravel\Requests\Portal\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class SecurityRequest extends FormRequest
{

    public function rules()
    {

        $rules = [
            'password' => 'required|string|min:8|confirmed',
            'current_password' => 'required|string|current_password:web',
        ];

        return $rules;
    }

    public function messages()
    {

        return [
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'current_password.required' => 'Current Password is required.',
            'current_password.current_password' => 'Your old password does not match our records.',
        ];
    }
}
