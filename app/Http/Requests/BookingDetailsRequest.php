<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class BookingDetailsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_type' => ['required', 'in:standard,deluxe,suite,presidential'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'number_of_guests' => ['required', 'integer', 'min:1', 'max:10'],
            'number_of_rooms' => ['required', 'integer', 'min:1', 'max:5'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
            'add_breakfast' => ['nullable', 'boolean'],
            'add_airport_transfer' => ['nullable', 'boolean'],
            'selected_products' => ['nullable', 'array'],
            'selected_products.*' => ['integer', 'exists:products,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'check_in_date.after_or_equal' => 'Check-in date cannot be in the past.',
            'check_out_date.after' => 'Check-out date must be after the check-in date.',
            'number_of_guests.max' => 'A single booking supports a maximum of 10 guests.',
            'number_of_rooms.max' => 'A single booking supports a maximum of 5 rooms.',
        ];
    }

    /**
     * Extra cross-field business rule: occupancy cannot exceed
     * 4 guests per room (a realistic hotel constraint).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $guests = (int) $this->input('number_of_guests');
            $rooms = (int) $this->input('number_of_rooms');

            if ($rooms > 0 && $guests > $rooms * 4) {
                $validator->errors()->add(
                    'number_of_guests',
                    "Too many guests for {$rooms} room(s). Maximum occupancy is ".($rooms * 4).' guests (4 per room).'
                );
            }

            // Sanity cap: no stay longer than 30 nights via this wizard
            if ($this->filled('check_in_date') && $this->filled('check_out_date')) {
                $nights = Carbon::parse($this->input('check_in_date'))
                    ->diffInDays(Carbon::parse($this->input('check_out_date')));

                if ($nights > 30) {
                    $validator->errors()->add(
                        'check_out_date',
                        'Stays longer than 30 nights must be booked directly with our reservations office.'
                    );
                }
            }
        });
    }
}
