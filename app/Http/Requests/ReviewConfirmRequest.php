<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ReviewConfirmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'terms_accepted' => ['required', 'accepted'],
            'signature_name' => ['required', 'string', 'min:3', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'terms_accepted.accepted' => 'You must accept the Terms & Conditions before confirming your booking.',
            'signature_name.required' => 'Please type your full name as your digital signature.',
        ];
    }

    /**
     * The typed "signature" must reasonably match the guest name
     * captured back in Step 1, to prevent accidental submissions
     * on behalf of someone else.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $wizard = $this->session()->get('sales_wizard', []);
            $guestName = strtolower(trim($wizard['step1']['full_name'] ?? ''));
            $signature = strtolower(trim($this->input('signature_name', '')));

            if ($guestName && $signature && $guestName !== $signature) {
                $validator->errors()->add(
                    'signature_name',
                    'Your signature must exactly match the guest name entered in Step 1: "' . ($wizard['step1']['full_name'] ?? '') . '".'
                );
            }
        });
    }
}
