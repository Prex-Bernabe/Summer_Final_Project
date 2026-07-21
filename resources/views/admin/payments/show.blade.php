@extends('layouts.app')

@section('title', 'Payment Details - ' . $payment->reference_no)

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;margin-bottom:30px;">
        <div>
            <h1 class="sh-step-title">💳 Payment Management</h1>
            <p class="sh-step-subtitle">Booking Reference: {{ $payment->reference_no }}</p>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="sh-btn sh-btn-secondary">&larr; Back to Payments</a>
    </div>

    @if (session('success'))
        <div class="sh-alert sh-alert-success" style="margin:20px 0;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        {{-- Booking Information --}}
        <div class="sh-card">
            <h2 style="font-size:18px;font-weight:600;margin-bottom:20px;">Booking Information</h2>
            
            <div class="info-row">
                <span class="info-label">Customer Name:</span>
                <span class="info-value">{{ $payment->full_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $payment->email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Phone:</span>
                <span class="info-value">{{ $payment->phone }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Room Type:</span>
                <span class="info-value">{{ $payment->roomTypeLabel() }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Check-in:</span>
                <span class="info-value">{{ $payment->check_in_date->format('M d, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Check-out:</span>
                <span class="info-value">{{ $payment->check_out_date->format('M d, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nights:</span>
                <span class="info-value">{{ $payment->nights }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Booking Status:</span>
                <span class="info-value">
                    @if ($payment->approval_status === 'pending')
                        <span class="sh-pill sh-pill-pending">Pending</span>
                    @elseif ($payment->approval_status === 'accepted')
                        <span class="sh-pill sh-pill-success">Accepted</span>
                    @else
                        <span class="sh-pill sh-pill-danger">Rejected</span>
                    @endif
                </span>
            </div>
        </div>

        {{-- Payment Information --}}
        <div class="sh-card">
            <h2 style="font-size:18px;font-weight:600;margin-bottom:20px;">Payment Details</h2>
            
            <div class="info-row">
                <span class="info-label">Total Amount:</span>
                <span class="info-value" style="font-size:24px;font-weight:700;color:#10b981;">₱{{ number_format($payment->total_amount, 2) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Payment Status:</span>
                <span class="info-value">
                    @if ($payment->payment_status === 'pending')
                        <span class="sh-pill sh-pill-pending">{{ $payment->paymentStatusLabel() }}</span>
                    @elseif ($payment->payment_status === 'paid')
                        <span class="sh-pill sh-pill-success">{{ $payment->paymentStatusLabel() }}</span>
                    @elseif ($payment->payment_status === 'refunded')
                        <span class="sh-pill sh-pill-info">{{ $payment->paymentStatusLabel() }}</span>
                    @else
                        <span class="sh-pill sh-pill-danger">{{ $payment->paymentStatusLabel() }}</span>
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Payment Method:</span>
                <span class="info-value">{{ $payment->paymentMethodLabel() }}</span>
            </div>
            @if ($payment->payment_reference)
                <div class="info-row">
                    <span class="info-label">Reference:</span>
                    <span class="info-value">{{ $payment->payment_reference }}</span>
                </div>
            @endif
            @if ($payment->deposit_amount)
                <div class="info-row">
                    <span class="info-label">Deposit Paid:</span>
                    <span class="info-value">₱{{ number_format($payment->deposit_amount, 2) }}</span>
                </div>
            @endif
            @if ($payment->remaining_balance)
                <div class="info-row">
                    <span class="info-label">Remaining Balance:</span>
                    <span class="info-value" style="color:#f59e0b;font-weight:600;">₱{{ number_format($payment->remaining_balance, 2) }}</span>
                </div>
            @endif
            @if ($payment->payment_completed_at)
                <div class="info-row">
                    <span class="info-label">Paid At:</span>
                    <span class="info-value">{{ $payment->payment_completed_at->format('M d, Y g:i A') }}</span>
                </div>
            @endif
            @if ($payment->payment_notes)
                <div class="info-row" style="flex-direction:column;align-items:flex-start;">
                    <span class="info-label">Notes:</span>
                    <span class="info-value" style="margin-top:4px;padding:12px;background:#f9fafb;border-radius:6px;width:100%;">{{ $payment->payment_notes }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Update Payment Status Form --}}
    <div class="sh-card" style="margin-top:30px;">
        <h2 style="font-size:18px;font-weight:600;margin-bottom:20px;">Update Payment Status</h2>
        
        <form method="POST" action="{{ route('admin.payments.update-status', $payment) }}" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            @csrf
            @method('PATCH')

            <div class="sh-form-group">
                <label class="sh-label">Payment Status <span style="color:red;">*</span></label>
                <select name="payment_status" class="sh-input" required>
                    <option value="pending" {{ $payment->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $payment->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="refunded" {{ $payment->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    <option value="failed" {{ $payment->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <div class="sh-form-group">
                <label class="sh-label">Payment Method</label>
                <select name="payment_method" class="sh-input">
                    <option value="">Select method</option>
                    <option value="bank_transfer" {{ $payment->payment_method === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="paypal" {{ $payment->payment_method === 'paypal' ? 'selected' : '' }}>PayPal</option>
                    <option value="stripe" {{ $payment->payment_method === 'stripe' ? 'selected' : '' }}>Credit/Debit Card</option>
                    <option value="cash" {{ $payment->payment_method === 'cash' ? 'selected' : '' }}>Cash on Arrival</option>
                </select>
            </div>

            <div class="sh-form-group">
                <label class="sh-label">Payment Reference/Transaction ID</label>
                <input type="text" name="payment_reference" class="sh-input" placeholder="e.g., TXN123456" value="{{ $payment->payment_reference }}">
            </div>

            <div class="sh-form-group">
                <label class="sh-label">Deposit Amount (₱)</label>
                <input type="number" name="deposit_amount" class="sh-input" step="0.01" min="0" placeholder="0.00" value="{{ $payment->deposit_amount }}">
            </div>

            <div class="sh-form-group" style="grid-column:1 / -1;">
                <label class="sh-label">Payment Notes</label>
                <textarea name="payment_notes" class="sh-input" rows="3" placeholder="Add any notes about this payment...">{{ $payment->payment_notes }}</textarea>
            </div>

            <div style="grid-column:1 / -1;">
                <button type="submit" class="sh-btn sh-btn-primary">Update Payment Status</button>
            </div>
        </form>
    </div>

    {{-- Refund Form --}}
    @if ($payment->payment_status === 'paid')
        <div class="sh-card" style="margin-top:30px;border:2px solid #ef4444;">
            <h2 style="font-size:18px;font-weight:600;margin-bottom:20px;color:#ef4444;">Process Refund</h2>
            
            <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" onsubmit="return confirm('Are you sure you want to process this refund?');" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                @csrf
                @method('PATCH')

                <div class="sh-form-group">
                    <label class="sh-label">Refund Amount (₱) <span style="color:red;">*</span></label>
                    <input type="number" name="refund_amount" class="sh-input" step="0.01" min="0" max="{{ $payment->total_amount }}" placeholder="0.00" required>
                    <p class="sh-muted" style="font-size:12px;margin-top:4px;">Maximum: ₱{{ number_format($payment->total_amount, 2) }}</p>
                </div>

                <div class="sh-form-group">
                    <label class="sh-label">Refund Reason <span style="color:red;">*</span></label>
                    <input type="text" name="refund_reason" class="sh-input" placeholder="e.g., Booking cancelled" required>
                </div>

                <div style="grid-column:1 / -1;">
                    <button type="submit" class="sh-btn" style="background:#ef4444;color:white;border-color:#ef4444;">Process Refund</button>
                </div>
            </form>
        </div>
    @endif

    <style>
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #6b7280;
            font-size: 14px;
        }
        .info-value {
            font-size: 14px;
            color: #1f2937;
        }
        .sh-pill-info {
            background: #dbeafe;
            color: #1e40af;
        }
    </style>
@endsection
