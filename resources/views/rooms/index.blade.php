@extends('layouts.app')

@section('title', 'Rooms · ' . $activeLabel)

@section('hero')
    <section class="sh-hero sh-hero-compact">
        <div class="sh-hero-inner">
            <span class="sh-eyebrow">Accommodations</span>
            <h1 class="sh-hero-title">Find Your Room</h1>
            <p class="sh-hero-copy">Browse by category to see live availability, photos, and nightly rates.</p>
        </div>
        <div class="sh-wave" aria-hidden="true">
            <svg viewBox="0 0 400 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,60 C80,110 120,10 200,55 C280,100 320,20 400,60 L400,120 L0,120 Z" fill="rgba(180,144,63,0.14)"/>
                <path d="M0,80 C90,40 150,110 220,75 C300,35 340,95 400,70 L400,120 L0,120 Z" fill="rgba(246,241,231,0.08)"/>
            </svg>
        </div>
    </section>
@endsection

@section('content')
    <nav class="sh-category-nav">
        @foreach ($categoryLinks as $key => $label)
            <a href="{{ route('rooms.category', $key) }}"
               class="sh-category-chip @if($activeCategory === $key) is-active @endif">
                {{ $label }}
            </a>
        @endforeach
    </nav>

    <div class="sh-room-grid">
        @forelse ($rooms as $room)
            <div class="sh-room-card" id="room-{{ $room['room_number'] }}">
                <div class="sh-room-media">
                    <img src="{{ $room['image'] }}" alt="{{ $room['name'] }}" loading="lazy">
                    <span class="sh-room-type-badge">{{ $room['type'] }}</span>
                    <span class="sh-room-badge @if($room['available'] <= 2) is-low @endif">
                        {{ $room['available'] }} {{ Str::plural('room', $room['available']) }} left
                    </span>
                </div>
                <div class="sh-room-body">
                    <div class="sh-room-top-row">
                        <h3 class="sh-room-name">{{ $room['name'] }}</h3>
                        <span class="sh-room-price">&#8369;{{ number_format($room['price'], 2) }}</span>
                    </div>
                    <p class="sh-room-sub">Room {{ $room['room_number'] }} &middot; Floor {{ $room['floor'] }}</p>

                    <div class="sh-room-specs">
                        <span class="sh-room-spec" title="Guests">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                            {{ $room['capacity'] }}
                        </span>
                        <span class="sh-room-spec" title="Beds">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            {{ $room['beds'] }} {{ Str::plural('bed', $room['beds']) }}
                        </span>
                        @if($room['wifi'])
                            <span class="sh-room-spec" title="Free Wi-Fi">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12.55a11 11 0 0114.08 0"/><path d="M8.5 16a6 6 0 017 0"/><circle cx="12" cy="20" r="1"/></svg>
                            </span>
                        @endif
                        @if($room['ac'])
                            <span class="sh-room-spec" title="Air-conditioned">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12h20M6 12v6M12 12v9M18 12v4"/></svg>
                            </span>
                        @endif
                    </div>

                    <div class="sh-room-actions">
                        <a href="#room-{{ $room['room_number'] }}-details" class="sh-btn sh-btn-outline-gold sh-btn-sm" data-room-details title="{{ $room['description'] }}">Details</a>
                        <a href="{{ route('sales.start') }}?room_type={{ urlencode($room['name']) }}" class="sh-btn sh-btn-confirm sh-btn-sm">Book</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="sh-room-empty">No rooms currently available in this category.</p>
        @endforelse
    </div>
@endsection
