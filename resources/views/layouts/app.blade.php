<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SUBO HOTEL') &mdash; Reservations</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,450;0,9..144,600;1,9..144,450&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/subo-hotel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking-calendar.css') }}">
</head>
<body>
    <header class="sh-header">
        <div class="sh-header-inner">
            <a href="{{ route('welcome') }}" class="sh-logo">
                <span class="sh-logo-mark">SUBO</span>
                <span class="sh-logo-sub">H&nbsp;&nbsp;O&nbsp;&nbsp;T&nbsp;&nbsp;E&nbsp;&nbsp;L</span>
            </a>

            {{-- ── Center: nav links (or step indicator on wizard pages) ── --}}
            @auth
                <nav class="sh-center-nav">
                    @isset($step)
                        <span class="sh-header-step">Step {{ $step }} of {{ $totalSteps ?? 4 }}</span>
                    @endisset
                    @if(auth()->user()->role !== 'admin')
                        <a href="{{ route('sales.start') }}" class="sh-header-cta">Book a Room</a>
                        <a href="{{ route('my-bookings.index') }}" class="sh-nav-item">My Bookings</a>
                        <a href="{{ route('contact.create') }}" class="sh-nav-item">Contact Us</a>
                    @endif
                    <a href="{{ route('products.index') }}" class="sh-nav-item">Rooms &amp; Services</a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="sh-nav-item">Dashboard</a>
                        <a href="{{ route('admin.calendar.index') }}" class="sh-nav-item">Calendar</a>
                        <a href="{{ route('admin.bookings.index') }}" class="sh-nav-item">Admin</a>
                        <a href="{{ route('admin.messages.index') }}" class="sh-nav-item">
                            Messages
                            @php($unreadMsgCount = \App\Models\ContactMessage::where('is_read', false)->count())
                            @if($unreadMsgCount > 0)
                                <span class="sh-notif-badge">{{ $unreadMsgCount > 9 ? '9+' : $unreadMsgCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.emails.compose') }}" class="sh-nav-item">Email Customers</a>
                    @endif
                    <a href="{{ route('notifications.index') }}" class="sh-nav-item">
                        Notifications
                        @php($unreadNotifCount = auth()->user()->unreadNotifications()->count())
                        @if($unreadNotifCount > 0)
                            <span class="sh-notif-badge">{{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}</span>
                        @endif
                    </a>
                </nav>
            @else
                <nav class="sh-center-nav">
                    <a href="{{ route('login') }}" class="sh-nav-item">Sign In</a>
                    <a href="{{ route('register') }}" class="sh-header-cta">Register</a>
                </nav>
            @endauth

            {{-- ── Right: greeting + sign out — always pinned here ── --}}
            @auth
                <div class="sh-header-right">
                    <div class="sh-greeting-wrap">
                        <span class="sh-greeting-label">Welcome back</span>
                        <span class="sh-greeting-name">{{ explode(' ', auth()->user()->name)[0] }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="sh-inline-form">
                        @csrf
                        <button type="submit" class="sh-signout-btn">Sign Out</button>
                    </form>
                </div>
            @endauth
        </div>
        <div class="sh-header-rule"></div>
    </header>

    <main class="sh-shell">
        @hasSection('side-panel')
            <div class="sh-shell-grid">
                <aside class="sh-side-panel">
                    @yield('side-panel')
                    <div class="sh-wave" aria-hidden="true">
                        <svg viewBox="0 0 400 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0,60 C80,110 120,10 200,55 C280,100 320,20 400,60 L400,120 L0,120 Z" fill="rgba(180,144,63,0.14)"/>
                            <path d="M0,80 C90,40 150,110 220,75 C300,35 340,95 400,70 L400,120 L0,120 Z" fill="rgba(246,241,231,0.08)"/>
                        </svg>
                    </div>
                </aside>

                <div class="sh-content-col">
                    @isset($step)
                        @include('partials.progress', ['step' => $step, 'totalSteps' => $totalSteps ?? 4])
                    @endisset

                    @include('partials.alerts')

                    <div class="sh-card">
                        @yield('content')
                    </div>
                </div>
            </div>
        @else
            @hasSection('hero')
                @yield('hero')
            @endif
            <div class="sh-shell-single">
                @include('partials.alerts')
                @yield('content')
            </div>
        @endif
    </main>

    <footer class="sh-footer">
        <div class="sh-footer-rule"></div>
        <p>&copy; {{ date('Y') }} Subo Hotel &mdash; Reservations are confirmed subject to our Terms &amp; Conditions and cancellation policy.</p>
    </footer>

    <script src="{{ asset('js/booking-calendar.js') }}"></script>
</body>
</html>