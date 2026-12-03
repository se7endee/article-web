<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class AdminRequest extends ApiRequestManager
{
    public function rules(): array
    {
        $rules = [
            'username' => [
                'required',
                'max:255',
                Rule::unique('admins', 'username')->ignore($this->route('id')),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($this->route('id')),
            ],
        ];

        if ($this->isEdit()) {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        } else {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username is required.',
            'email.email' => 'Invalid email address.',
            'email.unique' => 'Email address is already in use.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }

    protected function isEdit(): bool
    {
        return $this->route('id') !== null;
    }
}
