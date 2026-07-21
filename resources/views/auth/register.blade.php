@extends('layouts.app')

@section('title', 'Create Account')

@section('side-panel')
    <span class="sh-numeral">+</span>
    <span class="sh-eyebrow">Join Us</span>
    <h2 class="sh-side-title">Create your&nbsp;guest account</h2>
    <p class="sh-side-copy">One account, every future stay. We'll save your details so your next booking takes even less time.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Create Account</h1>
    <p class="sh-step-subtitle">A few details and you're ready to book.</p>

    <form method="POST" action="{{ route('register.attempt') }}" novalidate>
        @csrf

        <div class="sh-field">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" maxlength="100" autofocus
                   value="{{ old('name') }}"
                   class="@error('name') is-invalid @enderror">
            @error('name') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field-row">
            <div class="sh-field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" maxlength="150"
                       value="{{ old('email') }}"
                       class="@error('email') is-invalid @enderror">
                @error('email') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="sh-field">
                <label for="phone">Mobile Number <span class="sh-muted">(optional)</span></label>
                <input type="text" id="phone" name="phone" placeholder="09171234567"
                       value="{{ old('phone') }}"
                       class="@error('phone') is-invalid @enderror">
                @error('phone') <span class="sh-field-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="sh-field-row">
            <div class="sh-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       class="@error('password') is-invalid @enderror">
                @error('password') <span class="sh-field-error">{{ $message }}</span> @enderror
                <span class="sh-file-note">At least 8 characters, with upper &amp; lower case letters and a number.</span>
            </div>

            <div class="sh-field">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>
        </div>

        <div class="sh-actions sh-actions-end">
            <button type="submit" class="sh-btn sh-btn-primary">Create Account &rarr;</button>
        </div>
    </form>

    <p class="sh-auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
