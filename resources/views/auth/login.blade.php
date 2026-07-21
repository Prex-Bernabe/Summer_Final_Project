@extends('layouts.app')

@section('title', 'Sign In')

@section('side-panel')
    <span class="sh-numeral">&rarr;</span>
    <span class="sh-eyebrow">Welcome Back</span>
    <h2 class="sh-side-title">Good to see you&nbsp;again</h2>
    <p class="sh-side-copy">Sign in to pick up your reservation, review past stays, or start a brand new booking.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Sign In</h1>
    <p class="sh-step-subtitle">Enter your account details to continue to booking.</p>

    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
        @csrf

        <div class="sh-field">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" maxlength="150" autofocus
                   value="{{ old('email') }}"
                   class="@error('email') is-invalid @enderror">
            @error('email') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   class="@error('password') is-invalid @enderror">
            @error('password') <span class="sh-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="sh-field">
            <label class="sh-checkbox-label">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Keep me signed in on this device
            </label>
        </div>

        <div class="sh-actions">
            <a href="{{ route('password.request') }}" class="sh-hint">Forgot your password?</a>
            <button type="submit" class="sh-btn sh-btn-primary">Sign In &rarr;</button>
        </div>
    </form>

    <p class="sh-auth-switch">New to Subo Hotel? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
