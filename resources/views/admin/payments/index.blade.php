@extends('layouts.app')

@section('title', 'Payment Tracking')

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;">
        <div>
            <h1 class="sh-step-title">💳 Payment Tracking</h1>
            <p class="sh-step-subtitle">Monitor and manage booking payments and refunds.</p>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin:30px 0;">
        <div class="payment-card" style="background:#10b981;">
            <div style="font-size:14px;color:rgba(255,255,255,0.9);">Total Revenue</div>
            <div style="font-size:28px;font-weight:700;color:white;margin:8px 0;">₱{{ number_format($totalRevenue, 2) }}</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.8);">{{ $paidCount }} paid bookings</div>
        </div>

        <div class="payment-card" style="background:#f59e0b;">
            <div style="font-size:14px;color:rgba(255,255,255,0.9);">Pending Payments</div>
            <div style="font-size:28px;font-weight:700;color:white;margin:8px 0;">₱{{ number_format($pendingRevenue, 2) }}</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.8);">{{ $pendingCount }} awaiting payment</div>
        </div>

        <div class="payment-card" style="background:#3b82f6;">
            <div style="font-size:14px;color:rgba(255,255,255,0.9);">Refunded</div>
            <div style="font-size:28px;font-weight:700;color:white;margin:8px 0;">{{ $refundedCount }}</div>
            <div style="font-size:12px;color:rgba(255,255,255,0.8);">Total refunds issued</div>
        </div>
    </div>

    @if (session('success'))
        <div class="sh-alert sh-alert-success" style="margin:20px 0;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter tabs --}}
    <div class="sh-actions" style="margin:16px 0;">
        <a href="{{ route('admin.payments.index') }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'pending' ? 'sh-btn-active' : '' }}">
            Pending ({{ $pendingCount }})
        </a>
        <a href="{{ route('admin.payments.index', ['filter' => 'paid']) }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'paid' ? 'sh-btn-active' : '' }}">
            Paid ({{ $paidCount }})
        </a>
        <a href="{{ route('admin.payments.index', ['filter' => 'refunded']) }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'refunded' ? 'sh-btn-active' : '' }}">
            Refunded ({{ $refundedCount }})
        </a>
        <a href="{{ route('admin.payments.index', ['filter' => 'all']) }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'all' ? 'sh-btn-active' : '' }}">
            All Payments
        </a>
    </div>

    {{-- Payments Table --}}
    <div class="sh-card" style="margin-top:20px;">
        <div style="overflow-x:auto;">
            <table class="sh-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Room Type</th>
                        <th>Amount</th>
                        <th>Payment Status</th>
                        <th>Payment Method</th>
                        <th>Check-in</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td><strong>{{ $payment->reference_no }}</strong></td>
                            <td>
                                {{ $payment->full_name }}<br>
                                <small style="color:#6b7280;">{{ $payment->email }}</small>
                            </td>
                            <td>{{ $payment->roomTypeLabel() }}</td>
                            <td style="font-weight:600;">₱{{ number_format($payment->total_amount, 2) }}</td>
                            <td>
                                @if ($payment->payment_status === 'pending')
                                    <span class="sh-pill sh-pill-pending">{{ $payment->paymentStatusLabel() }}</span>
                                @elseif ($payment->payment_status === 'paid')
                                    <span class="sh-pill sh-pill-success">{{ $payment->paymentStatusLabel() }}</span>
                                @elseif ($payment->payment_status === 'refunded')
                                    <span class="sh-pill sh-pill-info">{{ $payment->paymentStatusLabel() }}</span>
                                @else
                                    <span class="sh-pill sh-pill-danger">{{ $payment->paymentStatusLabel() }}</span>
                                @endif
                            </td>
                            <td>{{ $payment->paymentMethodLabel() }}</td>
                            <td>{{ $payment->check_in_date->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.payments.show', $payment) }}" class="sh-btn sh-btn-secondary" style="padding:4px 12px;font-size:12px;">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:40px;color:#6b7280;">
                                No payments found for this filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($payments->hasPages())
        <div style="margin-top:30px;">
            {{ $payments->links() }}
        </div>
    @endif

    <style>
        .payment-card {
            padding: 24px;
            border-radius: 12px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .sh-btn-active {
            background: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
        .sh-pill-info {
            background: #dbeafe;
            color: #1e40af;
        }
    </style>
@endsection
