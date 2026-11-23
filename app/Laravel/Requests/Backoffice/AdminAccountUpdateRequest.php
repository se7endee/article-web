<?php

namespace App\Laravel\Requests\Backoffice;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class AdminAccountUpdateRequest extends FormRequest
{

    public function rules()
    {
        $id = $this->route('id') ?? auth('admin')->id();
        $rules = [
            'username' => 'required|string|max:255|unique:admins,username,' . $id,
            'email' => 'required|email|unique:admins,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
        ];

        return $rules;
    }

    public function messages()
    {

        return [
            'username.required' => 'Username is required.',
            'username.unique' => 'This username is already registered.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
