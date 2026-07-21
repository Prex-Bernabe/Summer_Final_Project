@extends('layouts.app')

@section('title', 'Reset Password')

@section('side-panel')
    <span class="sh-numeral">*</span>
    <span class="sh-eyebrow">Almost There</span>
    <h2 class="sh-side-title">Choose a new&nbsp;password</h2>
    <p class="sh-side-copy">Pick something secure you haven't used before. You'll use this the next time you sign in.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Reset Password</h1>
    <p class="sh-step-subtitle">Set a new password for your account.</p>

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="sh-field">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" maxlength="150"
                   value="{{ old('email', $email) }}"
                   class="@error('email') is-invalid @enderror">
            @error('email') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field-row">
            <div class="sh-field">
                <label for="password">New Password</label>
                <input type="password" id="password" name="password"
                       class="@error('password') is-invalid @enderror">
                @error('password') <span class="sh-field-error">{{ $message }}</span> @enderror
                <span class="sh-file-note">At least 8 characters, with upper &amp; lower case letters and a number.</span>
            </div>

            <div class="sh-field">
                <label for="password_confirmation">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>
        </div>

        <div class="sh-actions sh-actions-end">
            <button type="submit" class="sh-btn sh-btn-primary">Reset Password &rarr;</button>
        </div>
    </form>
@endsection
