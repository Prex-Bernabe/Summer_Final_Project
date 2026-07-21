@extends('layouts.app')

@section('title', 'Welcome')

@section('hero')
    <section class="sh-hero">
        <div class="sh-hero-inner">
            <span class="sh-eyebrow">Manila Bay &middot; Est. 1998</span>

            @auth
                <h1 class="sh-hero-title">Welcome back, {{ explode(' ', auth()->user()->name)[0] }}.</h1>
                <p class="sh-hero-copy">Your concierge is standing by. Pick up right where you left off and let's get your stay confirmed.</p>
                <div class="sh-hero-actions">
                    <a href="{{ route('sales.start') }}" class="sh-btn sh-btn-confirm">Reserve Your Stay &rarr;</a>
                </div>
            @else
                <h1 class="sh-hero-title">Welcome to Subo Hotel.</h1>
                <p class="sh-hero-copy">Warm, unhurried hospitality on the bay. Sign in or create a free account to check rates, pick your room, and confirm your reservation in minutes.</p>
                <div class="sh-hero-actions">
                    <a href="{{ route('register') }}" class="sh-btn sh-btn-confirm">Reserve Your Stay &rarr;</a>
                    <a href="{{ route('login') }}" class="sh-btn sh-btn-secondary sh-btn-on-dark">Sign In</a>
                </div>
            @endauth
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
    <div class="sh-feature-grid">
        <div class="sh-feature">
            <span class="sh-eyebrow">01</span>
            <h3>Rooms for every stay</h3>
            <p>From Standard to Presidential Suite — transparent nightly rates, no surprises at checkout.</p>
        </div>
        <div class="sh-feature">
            <span class="sh-eyebrow">02</span>
            <h3>Book in four easy steps</h3>
            <p>Guest details, dates, documents, and a final review — most guests finish in under five minutes.</p>
        </div>
        <div class="sh-feature">
            <span class="sh-eyebrow">03</span>
            <h3>Secure guest accounts</h3>
            <p>Your details are saved to your account so future stays are even quicker to book.</p>
        </div>
    </div>

    @guest
        <div class="sh-cta-banner">
            <div>
                <h3>Ready to book your room?</h3>
                <p class="sh-muted">Create a free account or sign in — it only takes a moment.</p>
            </div>
            <div class="sh-hero-actions">
                <a href="{{ route('register') }}" class="sh-btn sh-btn-primary">Create Account</a>
                <a href="{{ route('login') }}" class="sh-btn sh-btn-secondary">Sign In</a>
            </div>
        </div>
    @endguest
@endsection
