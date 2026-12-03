<?php

namespace App\Laravel\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class MessageRequest extends FormRequest
{

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'topic' => 'required|string|max:255',
            'message' => 'required|string|max:255',
        ];

        return $rules;
    }

    public function messages()
    {

        return [
            'name.required' => 'Name is required.',
            'topic.required' => 'Topic is required.',
            'message.required' => 'Message is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
        ];
    }
}
