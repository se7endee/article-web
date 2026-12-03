<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class ApiAuthRequest extends ApiRequestManager
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        $rules = [
            'password' => 'required|string',
        ];

        if ($this->is('*admin/auth/login')) {
            $rules['username'] = 'required|string';
        } else {
            $rules['email'] = 'required|string|email';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'username.required' => 'Username is required.',
            'email.required' => 'Email Address is required.',
            'password.required' => 'Password is required.',
            'email.email' => 'Please enter a valid email address.',
        ];
    }
}
