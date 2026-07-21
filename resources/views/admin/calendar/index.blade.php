@extends('layouts.app')

@section('title', 'Booking Calendar')

@section('content')
    <h1 class="sh-step-title">Booking Calendar</h1>
    <p class="sh-step-subtitle">Every booking application plotted by stay date. Click a date to see what's booked.</p>

    <x-booking-calendar
        mode="view"
        legend-label="Booked dates"
        :booked-dates-url="route('admin.calendar.data')"
    />

    <div class="sh-actions">
        <a href="{{ route('admin.bookings.index') }}" class="sh-btn sh-btn-secondary">&larr; Back to Bookings List</a>
    </div>
@endsection
