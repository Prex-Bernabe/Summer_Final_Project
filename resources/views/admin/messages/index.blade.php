@extends('layouts.app')

@section('title', 'Customer Messages')

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;">
        <div>
            <h1 class="sh-step-title">Customer Messages</h1>
            <p class="sh-step-subtitle">Messages sent by guests regarding their bookings or general enquiries.</p>
        </div>

        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('admin.messages.read-all') }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="sh-btn sh-btn-secondary">Mark all as read</button>
            </form>
        @endif
    </div>

    {{-- Filter tabs --}}
    <div class="sh-actions" style="margin:16px 0;">
        <a href="{{ route('admin.messages.index') }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'all' ? 'sh-btn-active' : '' }}">
            All ({{ $messages->total() }})
        </a>
        <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'unread' ? 'sh-btn-active' : '' }}">
            Unread ({{ $unreadCount }})
        </a>
    </div>

    <ul class="sh-notif-list">
        @forelse ($messages as $message)
            <li class="sh-notif-item {{ $message->is_read ? '' : 'is-unread' }}">
                <div class="sh-notif-item-top">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                        @if (!$message->is_read)
                            <span class="sh-pill sh-pill-pending">New</span>
                        @endif
                        <span class="sh-pill {{ $message->requestTypePillClass() }}">{{ $message->requestTypeLabel() }}</span>
                        @if ($message->isRefundRequest() && $message->refund_status === 'confirmed')
                            <span class="sh-pill sh-pill-accepted">Refund Confirmed</span>
                        @endif
                        <strong style="font-size:14px;">{{ $message->subject }}</strong>
                        <span class="sh-muted" style="font-size:12px;">{{ $message->created_at->diffForHumans() }}</span>
                    </div>

                    <div style="display:flex;gap:8px;">
                        @if (!$message->is_read)
                            <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="sh-btn sh-btn-secondary" style="padding:4px 12px;font-size:12px;">
                                    Mark as read
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('admin.messages.show', $message) }}"
                           class="sh-btn sh-btn-primary"
                           style="padding:4px 14px;font-size:12px;">
                            View &rarr;
                        </a>
                    </div>
                </div>

                <p class="sh-notif-message" style="margin-top:6px;">
                    <span class="sh-muted">From:</span>
                    <strong>{{ $message->user->name }}</strong>
                    <span class="sh-muted">&lt;{{ $message->user->email }}&gt;</span>
                </p>

                @if ($message->salesSubmission)
                    <p class="sh-notif-meta" style="margin-top:4px;">
                        Booking reference: <strong>{{ $message->salesSubmission->reference_no }}</strong>
                        &middot; {{ $message->salesSubmission->roomTypeLabel() }}
                        &middot; Check-in {{ $message->salesSubmission->check_in_date->format('M j, Y') }}
                    </p>
                @endif

                <p class="sh-muted" style="margin-top:6px;font-size:13px;">
                    {{ str()->limit($message->message, 120) }}
                </p>
            </li>
        @empty
            <li class="sh-muted">No messages found.</li>
        @endforelse
    </ul>

    <div style="margin-top:20px;">
        {{ $messages->links() }}
    </div>
@endsection
