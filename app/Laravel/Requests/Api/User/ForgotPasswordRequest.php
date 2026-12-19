<?php

namespace App\Laravel\Requests\Api\User;

use App\Laravel\Models\User;
use App\Laravel\Requests\ApiRequestManager;

class ForgotPasswordRequest extends ApiRequestManager
{
    public function rules()
    {
        $rules = [
            'email' => 'required|string|email',
        ];

        if ($this->query('verify') && count($this->query()) === 1 && User::where('reset_token', $this->query('verify'))->exists()) {
            $rules['email'] = '';
            $rules['otp'] = 'required|integer|digits:6';
        }

        if ($this->query('verified_token') && count($this->query()) === 1 && User::where('reset_token', strrev($this->query('verified_token')))->whereNull('otp')->exists()) {
            $rules['email'] = '';
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'email.required' => 'Email Address is required.',
            'email.email' => 'Please enter a valid email address.',

            'otp.required' => 'One-time-password (OTP) is required.',
            'otp.integer' => 'One-time-password (OTP) must be a number.',
            'otp.digits' => 'One-time-password (OTP) must be exactly :digits digits.',

            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
