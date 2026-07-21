@extends('layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;">
        <div>
            <h1 class="sh-step-title">📊 Analytics Dashboard</h1>
            <p class="sh-step-subtitle">Business insights and performance metrics for SUBO Hotel.</p>
        </div>
    </div>

    {{-- Key Metrics Cards --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;margin:30px 0;">
        <div class="analytics-card">
            <div class="analytics-card-icon" style="background:#10b981;">💰</div>
            <div>
                <p class="analytics-label">Total Revenue</p>
                <p class="analytics-value">₱{{ number_format($totalRevenue, 2) }}</p>
                <p class="analytics-sub">From accepted bookings</p>
            </div>
        </div>

        <div class="analytics-card">
            <div class="analytics-card-icon" style="background:#3b82f6;">📅</div>
            <div>
                <p class="analytics-label">Total Bookings</p>
                <p class="analytics-value">{{ number_format($totalBookings) }}</p>
                <p class="analytics-sub">{{ $conversionRate }}% acceptance rate</p>
            </div>
        </div>

        <div class="analytics-card">
            <div class="analytics-card-icon" style="background:#f59e0b;">⏳</div>
            <div>
                <p class="analytics-label">Pending Bookings</p>
                <p class="analytics-value">{{ $pendingBookings }}</p>
                <p class="analytics-sub">Awaiting review</p>
            </div>
        </div>

        <div class="analytics-card">
            <div class="analytics-card-icon" style="background:#8b5cf6;">👥</div>
            <div>
                <p class="analytics-label">Total Customers</p>
                <p class="analytics-value">{{ number_format($totalCustomers) }}</p>
                <p class="analytics-sub">Registered users</p>
            </div>
        </div>

        <div class="analytics-card">
            <div class="analytics-card-icon" style="background:#06b6d4;">💵</div>
            <div>
                <p class="analytics-label">Avg Booking Value</p>
                <p class="analytics-value">₱{{ number_format($avgBookingValue, 2) }}</p>
                <p class="analytics-sub">Per accepted booking</p>
            </div>
        </div>

        <div class="analytics-card">
            <div class="analytics-card-icon" style="background:#ec4899;">✅</div>
            <div>
                <p class="analytics-label">Accepted Bookings</p>
                <p class="analytics-value">{{ $acceptedBookings }}</p>
                <p class="analytics-sub">{{ $rejectedBookings }} rejected</p>
            </div>
        </div>
    </div>

    {{-- Charts Row 1 --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(400px,1fr));gap:20px;margin:30px 0;">
        {{-- Revenue by Month Chart --}}
        <div class="sh-card">
            <h2 class="sh-step-title" style="font-size:18px;margin-bottom:20px;">📈 Revenue Trend (Last 12 Months)</h2>
            <canvas id="revenueChart" height="300"></canvas>
        </div>

        {{-- Bookings by Status Pie Chart --}}
        <div class="sh-card">
            <h2 class="sh-step-title" style="font-size:18px;margin-bottom:20px;">📊 Bookings by Status</h2>
            <canvas id="statusChart" height="300"></canvas>
        </div>
    </div>

    {{-- Charts Row 2 --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(400px,1fr));gap:20px;margin:30px 0;">
        {{-- Popular Room Types --}}
        <div class="sh-card">
            <h2 class="sh-step-title" style="font-size:18px;margin-bottom:20px;">🏨 Popular Room Types</h2>
            <canvas id="roomTypesChart" height="300"></canvas>
        </div>

        {{-- Revenue by Category --}}
        <div class="sh-card">
            <h2 class="sh-step-title" style="font-size:18px;margin-bottom:20px;">🎯 Services Overview</h2>
            <canvas id="categoryChart" height="300"></canvas>
        </div>
    </div>

    {{-- Recent Bookings Table --}}
    <div class="sh-card" style="margin-top:30px;">
        <h2 class="sh-step-title" style="font-size:18px;margin-bottom:20px;">📋 Recent Bookings</h2>
        <div style="overflow-x:auto;">
            <table class="sh-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Customer</th>
                        <th>Room Type</th>
                        <th>Check-in</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->reference_no }}</strong></td>
                            <td>{{ $booking->user->name ?? 'N/A' }}</td>
                            <td>{{ $booking->roomTypeLabel() }}</td>
                            <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                            <td>₱{{ number_format($booking->total_amount, 2) }}</td>
                            <td>
                                @if ($booking->approval_status === 'pending')
                                    <span class="sh-pill sh-pill-pending">Pending</span>
                                @elseif ($booking->approval_status === 'accepted')
                                    <span class="sh-pill sh-pill-success">Accepted</span>
                                @else
                                    <span class="sh-pill sh-pill-danger">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px;color:#6b7280;">
                                No bookings yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Chart.js Script --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Revenue by Month Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: @json($revenueByMonth->pluck('month')),
                datasets: [{
                    label: 'Revenue (₱)',
                    data: @json($revenueByMonth->pluck('revenue')),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Revenue: ₱' + context.parsed.y.toLocaleString('en-PH', {minimumFractionDigits: 2});
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString('en-PH');
                            }
                        }
                    }
                }
            }
        });

        // Bookings by Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: @json($bookingsByStatus->pluck('status')),
                datasets: [{
                    data: @json($bookingsByStatus->pluck('count')),
                    backgroundColor: ['#f59e0b', '#10b981', '#ef4444']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Popular Room Types Chart
        const roomTypesCtx = document.getElementById('roomTypesChart').getContext('2d');
        new Chart(roomTypesCtx, {
            type: 'bar',
            data: {
                labels: @json($popularRoomTypes->pluck('room_type')),
                datasets: [{
                    label: 'Bookings',
                    data: @json($popularRoomTypes->pluck('bookings')),
                    backgroundColor: '#3b82f6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Revenue by Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: @json($revenueByCategory->pluck('name')),
                datasets: [{
                    label: 'Products Count',
                    data: @json($revenueByCategory->pluck('products_count')),
                    backgroundColor: '#8b5cf6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { beginAtZero: true }
                }
            }
        });
    </script>

    <style>
        .analytics-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .analytics-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .analytics-card-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        .analytics-label {
            font-size: 13px;
            color: #6b7280;
            margin: 0 0 4px 0;
            font-weight: 500;
        }
        .analytics-value {
            font-size: 26px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
            line-height: 1.2;
        }
        .analytics-sub {
            font-size: 12px;
            color: #9ca3af;
            margin: 4px 0 0 0;
        }
        .sh-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sh-table th {
            background: #f9fafb;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
        }
        .sh-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }
        .sh-table tr:hover {
            background: #f9fafb;
        }
        .sh-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .sh-pill-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .sh-pill-success {
            background: #d1fae5;
            color: #065f46;
        }
        .sh-pill-danger {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
@endsection
