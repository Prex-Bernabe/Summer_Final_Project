@extends('layouts.app')

@section('title', 'Verify Your Email')

@section('side-panel')
    <span class="sh-numeral">✓</span>
    <span class="sh-eyebrow">Security Check</span>
    <h2 class="sh-side-title">Almost&nbsp;there!</h2>
    <p class="sh-side-copy">We've sent a 6-digit verification code to your email address. Please check your inbox and enter the code below to continue.</p>
@endsection

@section('content')
    <h1 class="sh-step-title">Verify Your Email</h1>
    <p class="sh-step-subtitle">Enter the 6-digit code sent to <strong>{{ $email }}</strong></p>

    <form method="POST" action="{{ route('otp.verify') }}" novalidate>
        @csrf

        <div class="sh-field">
            <label for="otp_code">Verification Code</label>
            <input type="text" 
                   id="otp_code" 
                   name="otp_code" 
                   maxlength="6" 
                   pattern="[0-9]{6}"
                   autofocus
                   autocomplete="off"
                   placeholder="Enter 6-digit code"
                   value="{{ old('otp_code') }}"
                   class="@error('otp_code') is-invalid @enderror"
                   style="font-size: 24px; letter-spacing: 8px; text-align: center; font-family: 'Courier New', monospace;">
            @error('otp_code') <span class="sh-field-error">{{ $message }}</span> @enderror
            <small style="display: block; margin-top: 8px; color: #6b7280;">This code expires in 10 minutes</small>
        </div>

        <div class="sh-actions">
            <button type="submit" class="sh-btn sh-btn-primary">Verify &amp; Continue &rarr;</button>
        </div>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}" style="margin-top: 20px; text-align: center;">
        @csrf
        <p class="sh-auth-switch">
            Didn't receive the code? 
            <button type="submit" style="background: none; border: none; color: #4f46e5; text-decoration: underline; cursor: pointer; padding: 0; font-size: inherit;">
                Resend Code
            </button>
        </p>
    </form>

    <script>
        // Auto-submit when 6 digits are entered
        document.getElementById('otp_code').addEventListener('input', function(e) {
            // Remove all spaces and non-numeric characters
            this.value = this.value.replace(/[\s\D]/g, '');
            
            // Auto-submit when 6 digits are entered
            if (this.value.length === 6) {
                // Small delay for better UX
                setTimeout(() => {
                    this.form.submit();
                }, 500);
            }
        });

        // Prevent non-numeric input and spaces
        document.getElementById('otp_code').addEventListener('keypress', function(e) {
            if (e.key < '0' || e.key > '9') {
                e.preventDefault();
            }
        });

        // Handle paste events to clean pasted content
        document.getElementById('otp_code').addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const cleanedText = pastedText.replace(/[\s\D]/g, '').substring(0, 6);
            this.value = cleanedText;
            
            // Trigger input event to handle auto-submit
            this.dispatchEvent(new Event('input'));
        });
    </script>
@endsection
