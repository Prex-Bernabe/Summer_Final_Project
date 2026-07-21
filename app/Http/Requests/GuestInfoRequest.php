<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuestInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[a-zA-Z\s\.\-\']+$/'],
            'email' => ['required', 'string', 'email:filter', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^(\+63|0)9\d{9}$/'],
            'address' => ['required', 'string', 'min:10', 'max:255'],
            'id_type' => ['required', 'in:passport,national_id,drivers_license,sss_id,umid'],
            'id_number' => ['required', 'string', 'min:5', 'max:30', 'alpha_num'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.regex' => 'Full name may only contain letters, spaces, periods, hyphens and apostrophes.',
            'phone.regex' => 'Enter a valid PH mobile number, e.g. 09171234567 or +639171234567.',
            'address.min' => 'Please provide a more complete address (at least 10 characters).',
            'id_number.alpha_num' => 'ID number should only contain letters and numbers (no spaces or symbols).',
            'id_type.in' => 'Please select a valid, recognized government ID type.',
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'full name',
            'id_type' => 'ID type',
            'id_number' => 'ID number',
        ];
    }
}
