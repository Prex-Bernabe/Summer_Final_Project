<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-zA-Z\s\.\-\']+$/'],
            'email' => ['required', 'string', 'email:filter', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'regex:/^(\+63|0)9\d{9}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Name may only contain letters, spaces, periods, hyphens and apostrophes.',
            'email.unique' => 'An account with this email address already exists. Try signing in instead.',
            'phone.regex' => 'Enter a valid PH mobile number, e.g. 09171234567 or +639171234567.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'full name',
        ];
    }
}
