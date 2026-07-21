@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h1 class="sh-step-title">Admin Dashboard</h1>
    <p class="sh-step-subtitle">A quick look at how Subo Hotel is doing right now.</p>

    <div class="sh-stats-grid">
        <div class="sh-stat-card">
            <span class="sh-stat-value">{{ $stats['total_bookings'] }}</span>
            <span class="sh-stat-label">Total Bookings</span>
        </div>
        <div class="sh-stat-card">
            <span class="sh-stat-value">{{ $stats['total_users'] }}</span>
            <span class="sh-stat-label">Total Users</span>
        </div>
        <div class="sh-stat-card">
            <span class="sh-stat-value">{{ $stats['pending_bookings'] }}</span>
            <span class="sh-stat-label">Pending Review</span>
        </div>
        <div class="sh-stat-card">
            <span class="sh-stat-value">{{ $stats['accepted_bookings'] }}</span>
            <span class="sh-stat-label">Accepted</span>
        </div>
        <div class="sh-stat-card">
            <span class="sh-stat-value">{{ $stats['rejected_bookings'] }}</span>
            <span class="sh-stat-label">Rejected</span>
        </div>
    </div>

    <div class="sh-actions">
        <a href="{{ route('admin.calendar.index') }}" class="sh-btn sh-btn-primary">View Booking Calendar &rarr;</a>
        <a href="{{ route('admin.bookings.index') }}" class="sh-btn sh-btn-secondary">Review Bookings &rarr;</a>
        <a href="{{ route('admin.emails.compose') }}" class="sh-btn sh-btn-secondary">Email Customers &rarr;</a>
    </div>
@endsection
