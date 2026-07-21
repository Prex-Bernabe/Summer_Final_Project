@extends('layouts.app')

@section('title', 'Step 3 - Documents')

@section('side-panel')
    <span class="sh-numeral">III</span>
    <span class="sh-eyebrow">Verification</span>
    <h2 class="sh-side-title">Secure your&nbsp;reservation</h2>
    <p class="sh-side-copy">A valid ID and proof of payment keep your booking protected. Both are held in strict confidence by our reservations office.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Step 3 &middot; Documents &amp; Payment Proof</h1>
    <p class="sh-step-subtitle">Upload a valid ID, your payment proof, and any supporting documents.</p>

    <form method="POST" action="{{ route('sales.step.store', ['step' => 3]) }}" enctype="multipart/form-data" novalidate>
        @csrf

        <div class="sh-field">
            <label for="id_document">Valid Government ID (JPG, PNG, or PDF &mdash; max 5MB)</label>
            <input type="file" id="id_document" name="id_document" accept=".jpg,.jpeg,.png,.pdf"
                   class="@error('id_document') is-invalid @enderror">
            @error('id_document') <span class="sh-field-error">{{ $message }}</span> @enderror
            @if (!empty($wizard['step3']['id_document_name']))
                <span class="sh-file-note">Previously uploaded: {{ $wizard['step3']['id_document_name'] }}</span>
            @endif
        </div>

        <div class="sh-field">
            <label for="payment_proof">Payment Proof / Receipt (JPG, PNG, or PDF &mdash; max 5MB)</label>
            <input type="file" id="payment_proof" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"
                   class="@error('payment_proof') is-invalid @enderror">
            @error('payment_proof') <span class="sh-field-error">{{ $message }}</span> @enderror
            @if (!empty($wizard['step3']['payment_proof_name']))
                <span class="sh-file-note">Previously uploaded: {{ $wizard['step3']['payment_proof_name'] }}</span>
            @endif
        </div>

        <div class="sh-field">
            <label for="additional_documents">Additional Supporting Documents (optional, up to 5 files)</label>
            <input type="file" id="additional_documents" name="additional_documents[]" accept=".jpg,.jpeg,.png,.pdf" multiple
                   class="@error('additional_documents') is-invalid @enderror @error('additional_documents.*') is-invalid @enderror">
            @error('additional_documents') <span class="sh-field-error">{{ $message }}</span> @enderror
            @error('additional_documents.*') <span class="sh-field-error">{{ $message }}</span> @enderror
            @if (!empty($wizard['step3']['additional_count']))
                <span class="sh-file-note">{{ $wizard['step3']['additional_count'] }} additional document(s) previously uploaded.</span>
            @endif
        </div>

        <p class="sh-hint">All files must be re-uploaded if you revisit this step &mdash; this keeps your submission secure.</p>

        <div class="sh-actions">
            <a href="{{ route('sales.step.show', ['step' => 2]) }}" class="sh-btn sh-btn-secondary">&larr; Back</a>
            <button type="submit" class="sh-btn sh-btn-primary">Continue to Review &rarr;</button>
        </div>
    </form>
@endsection
