<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|confirmed|min:6',
            'current_password' => 'nullable|required_with:password|string|current_password:sanctum',
        ];
    }
}
