<?php

namespace App\Laravel\Requests\Backoffice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class UserPasswordRequest extends FormRequest
{

    public function rules()
    {
        $rules = [
            'password' => 'required|string|min:8|confirmed',
        ];

        return $rules;
    }

    public function messages()
    {

        return [
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
