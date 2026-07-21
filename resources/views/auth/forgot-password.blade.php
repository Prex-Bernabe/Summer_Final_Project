@extends('layouts.app')

@section('title', 'Forgot Password')

@section('side-panel')
    <span class="sh-numeral">?</span>
    <span class="sh-eyebrow">Account Recovery</span>
    <h2 class="sh-side-title">Let's get you back&nbsp;in</h2>
    <p class="sh-side-copy">Enter the email address on your account and we'll send a link to reset your password.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Forgot Password</h1>
    <p class="sh-step-subtitle">We'll email you a secure link to choose a new password.</p>

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div class="sh-field">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" maxlength="150" autofocus
                   value="{{ old('email') }}"
                   class="@error('email') is-invalid @enderror">
            @error('email') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-actions sh-actions-end">
            <button type="submit" class="sh-btn sh-btn-primary">Send Reset Link &rarr;</button>
        </div>
    </form>

    <p class="sh-auth-switch"><a href="{{ route('login') }}">&larr; Back to Sign In</a></p>
@endsection
