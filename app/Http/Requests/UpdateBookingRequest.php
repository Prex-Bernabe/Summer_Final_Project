<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingRequest extends FormRequest
{
    /**
     * Authorization is also enforced in the controller via the BookingPolicy;
     * this just lets validation run for anyone who reaches the route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules. All fields are optional (PATCH-style update) —
     * only what's supplied gets validated and updated.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'room_type' => ['sometimes', 'required', 'string', 'max:100'],
            'check_in' => ['sometimes', 'required', 'date'],
            'check_out' => ['sometimes', 'required', 'date', 'after:check_in'],
            'guests' => ['sometimes', 'required', 'integer', 'min:1', 'max:10'],
            'status' => ['sometimes', 'required', Rule::in(['pending', 'confirmed', 'cancelled'])],
        ];
    }
}
