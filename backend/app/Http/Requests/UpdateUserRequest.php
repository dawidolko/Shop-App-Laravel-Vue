<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * The name and password form. Laravel counts a value of spaces as absent and
 * skips every rule of it, so after() refuses such a password.
 */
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

    public function after(): array
    {
        return [function (Validator $validator) {
            $password = $this->input('password');
            if (is_string($password) && $password !== '' && trim($password) === '') {
                $validator->errors()->add('password', 'The password cannot be made of spaces only.');
            }
        }];
    }
}
