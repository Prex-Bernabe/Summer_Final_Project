<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentsUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_document' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'additional_documents' => ['nullable', 'array', 'max:5'],
            'additional_documents.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_document.required' => 'Please upload a clear photo or scan of a valid government ID.',
            'id_document.mimes' => 'ID document must be a JPG, PNG, or PDF file.',
            'id_document.max' => 'ID document must not exceed 5 MB.',
            'payment_proof.required' => 'Please upload proof of your down payment or full payment.',
            'payment_proof.mimes' => 'Payment proof must be a JPG, PNG, or PDF file.',
            'payment_proof.max' => 'Payment proof must not exceed 5 MB.',
            'additional_documents.max' => 'You may attach at most 5 additional supporting documents.',
            'additional_documents.*.mimes' => 'Each additional document must be a JPG, PNG, or PDF file.',
            'additional_documents.*.max' => 'Each additional document must not exceed 5 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'id_document' => 'ID document',
            'payment_proof' => 'payment proof',
            'additional_documents' => 'additional documents',
            'additional_documents.*' => 'additional document',
        ];
    }
}
