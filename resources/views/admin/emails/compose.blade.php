@extends('layouts.app')

@section('title', 'Send Email to Customers')

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;">
        <div>
            <h1 class="sh-step-title">Send Email to Customers</h1>
            <p class="sh-step-subtitle">Compose and send custom emails directly to customer Gmail inboxes.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="sh-alert sh-alert-success" style="margin:20px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="sh-alert sh-alert-danger" style="margin:20px 0;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="sh-alert sh-alert-danger" style="margin:20px 0;">
            <ul style="margin:0;padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="sh-card" style="margin-top:20px;">
        <form method="POST" action="{{ route('admin.emails.send') }}" style="display:flex;flex-direction:column;gap:24px;">
            @csrf

            {{-- Recipient Type Selection --}}
            <div class="sh-form-group">
                <label class="sh-label">Recipient Type <span style="color:red;">*</span></label>
                <select name="recipient_type" id="recipientType" class="sh-input" required>
                    <option value="">Select recipient type</option>
                    <option value="single" {{ old('recipient_type') === 'single' ? 'selected' : '' }}>Single User</option>
                    <option value="all" {{ old('recipient_type') === 'all' ? 'selected' : '' }}>All Users</option>
                    <option value="custom" {{ old('recipient_type') === 'custom' ? 'selected' : '' }}>Custom Email</option>
                </select>
                <p class="sh-muted" style="font-size:12px;margin-top:4px;">Choose whether to send to a specific user, all users, or a custom email address.</p>
            </div>

            {{-- Single User Selection --}}
            <div class="sh-form-group" id="singleUserField" style="display:none;">
                <label class="sh-label">Select User <span style="color:red;">*</span></label>
                <select name="user_id" class="sh-input">
                    <option value="">Select a user</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Custom Email Field --}}
            <div class="sh-form-group" id="customEmailField" style="display:none;">
                <label class="sh-label">Email Address <span style="color:red;">*</span></label>
                <input type="email" name="custom_email" class="sh-input" placeholder="customer@example.com" value="{{ old('custom_email') }}">
                <p class="sh-muted" style="font-size:12px;margin-top:4px;">Enter any Gmail address to send the email to.</p>
            </div>

            {{-- Recipient Name (for custom email) --}}
            <div class="sh-form-group" id="recipientNameField" style="display:none;">
                <label class="sh-label">Recipient Name <span style="color:red;">*</span></label>
                <input type="text" name="recipient_name" class="sh-input" placeholder="e.g., John Doe" value="{{ old('recipient_name') }}">
                <p class="sh-muted" style="font-size:12px;margin-top:4px;">How should we address the recipient in the email?</p>
            </div>

            {{-- Email Subject --}}
            <div class="sh-form-group">
                <label class="sh-label">Email Subject <span style="color:red;">*</span></label>
                <input type="text" name="subject" class="sh-input" placeholder="e.g., Special Discount Offer" value="{{ old('subject') }}" required>
            </div>

            {{-- Email Message --}}
            <div class="sh-form-group">
                <label class="sh-label">Email Message <span style="color:red;">*</span></label>
                <textarea name="message" class="sh-input" rows="10" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                <p class="sh-muted" style="font-size:12px;margin-top:4px;">This message will be sent directly to the customer's Gmail inbox.</p>
            </div>

            {{-- Admin Name --}}
            <div class="sh-form-group">
                <label class="sh-label">Your Name (Signature) <span style="color:red;">*</span></label>
                <input type="text" name="admin_name" class="sh-input" placeholder="e.g., Admin Team / Your Name" value="{{ old('admin_name', Auth::user()->name) }}" required>
                <p class="sh-muted" style="font-size:12px;margin-top:4px;">This will appear as the signature in the email.</p>
            </div>

            {{-- Submit Buttons --}}
            <div class="sh-actions" style="justify-content:flex-end;gap:12px;">
                <a href="{{ route('dashboard') }}" class="sh-btn sh-btn-secondary">Cancel</a>
                <button type="submit" class="sh-btn sh-btn-primary">Send Email</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const recipientTypeSelect = document.getElementById('recipientType');
            const singleUserField = document.getElementById('singleUserField');
            const customEmailField = document.getElementById('customEmailField');
            const recipientNameField = document.getElementById('recipientNameField');

            function toggleFields() {
                const type = recipientTypeSelect.value;
                
                // Hide all conditional fields
                singleUserField.style.display = 'none';
                customEmailField.style.display = 'none';
                recipientNameField.style.display = 'none';

                // Show relevant fields based on type
                if (type === 'single') {
                    singleUserField.style.display = 'block';
                } else if (type === 'custom') {
                    customEmailField.style.display = 'block';
                    recipientNameField.style.display = 'block';
                }
            }

            recipientTypeSelect.addEventListener('change', toggleFields);
            
            // Initialize on page load
            toggleFields();
        });
    </script>
@endsection
