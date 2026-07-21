@extends('layouts.app')

@section('title', 'Step 1 - Guest Information')

@section('side-panel')
    <span class="sh-numeral">I</span>
    <span class="sh-eyebrow">Guest Profile</span>
    <h2 class="sh-side-title">Tell us who's&nbsp;arriving</h2>
    <p class="sh-side-copy">Every stay begins with a name. Share your details so our concierge team can prepare a welcome worthy of your visit.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Step 1 &middot; Guest Information</h1>
    <p class="sh-step-subtitle">Tell us who's staying with us.</p>

    <form method="POST" action="{{ route('sales.step.store', ['step' => 1]) }}" novalidate>
        @csrf

        <div class="sh-field">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" maxlength="100"
                   value="{{ old('full_name', $wizard['step1']['full_name'] ?? '') }}"
                   class="@error('full_name') is-invalid @enderror">
            @error('full_name') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field-row">
            <div class="sh-field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" maxlength="150"
                       value="{{ old('email', $wizard['step1']['email'] ?? '') }}"
                       class="@error('email') is-invalid @enderror">
                @error('email') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="sh-field">
                <label for="phone">Mobile Number</label>
                <input type="text" id="phone" name="phone" placeholder="09171234567"
                       value="{{ old('phone', $wizard['step1']['phone'] ?? '') }}"
                       class="@error('phone') is-invalid @enderror">
                @error('phone') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="sh-field">
            <label for="address">Home Address</label>
            <input type="text" id="address" name="address" maxlength="255"
                   value="{{ old('address', $wizard['step1']['address'] ?? '') }}"
                   class="@error('address') is-invalid @enderror">
            @error('address') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field-row">
            <div class="sh-field">
                <label for="id_type">Government ID Type</label>
                <select id="id_type" name="id_type" class="@error('id_type') is-invalid @enderror">
                    <option value="">-- Select ID Type --</option>
                    @php $currentIdType = old('id_type', $wizard['step1']['id_type'] ?? ''); @endphp
                    <option value="passport" @selected($currentIdType === 'passport')>Passport</option>
                    <option value="national_id" @selected($currentIdType === 'national_id')>Philippine National ID</option>
                    <option value="drivers_license" @selected($currentIdType === 'drivers_license')>Driver's License</option>
                    <option value="sss_id" @selected($currentIdType === 'sss_id')>SSS ID</option>
                    <option value="umid" @selected($currentIdType === 'umid')>UMID</option>
                </select>
                @error('id_type') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="sh-field">
                <label for="id_number">ID Number</label>
                <input type="text" id="id_number" name="id_number" maxlength="30"
                       value="{{ old('id_number', $wizard['step1']['id_number'] ?? '') }}"
                       class="@error('id_number') is-invalid @enderror">
                @error('id_number') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="sh-actions sh-actions-end">
            <button type="submit" class="sh-btn sh-btn-primary">Continue to Booking Details &rarr;</button>
        </div>
    </form>
@endsection
