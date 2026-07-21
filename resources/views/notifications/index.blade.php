@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;">
        <div>
            <h1 class="sh-step-title">Notifications</h1>
            <p class="sh-step-subtitle">Updates on your booking applications, including any reason an admin left when reviewing them.</p>
        </div>

        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="sh-btn sh-btn-secondary">Mark all as read</button>
            </form>
        @endif
    </div>

    <ul class="sh-notif-list" style="margin-top:20px;">
        @forelse ($notifications as $notification)
            @php
                $data      = $notification->data;
                $typeLabel = $data['type_label'] ?? null;
                $action    = $data['action'] ?? null;
                $status    = $data['approval_status'] ?? null;

                // Determine pill appearance.
                if ($typeLabel === 'booking_action_taken') {
                    $pillLabel = match ($action) {
                        'cancelled'     => 'Cancelled',
                        'dates_updated' => 'Dates Updated',
                        default         => 'Updated',
                    };
                    $pillClass = match ($action) {
                        'cancelled'     => 'sh-pill-rejected',
                        'dates_updated' => 'sh-pill-pending',
                        default         => 'sh-pill-pending',
                    };
                } elseif ($status) {
                    $pillLabel = ucfirst($status);
                    $pillClass = match ($status) {
                        'accepted' => 'sh-pill-accepted',
                        'rejected' => 'sh-pill-rejected',
                        default    => 'sh-pill-pending',
                    };
                } else {
                    $pillLabel = null;
                    $pillClass = '';
                }
            @endphp

            <li class="sh-notif-item {{ $notification->read_at ? '' : 'is-unread' }}">
                <div class="sh-notif-item-top">
                    <div>
                        @if ($pillLabel)
                            <span class="sh-pill {{ $pillClass }}">{{ $pillLabel }}</span>
                        @endif
                        <span class="sh-muted" style="font-size:12px;margin-left:6px;">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>

                    @if (!$notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="sh-btn sh-btn-secondary" style="padding:4px 12px;font-size:12px;">Mark as read</button>
                        </form>
                    @endif
                </div>

                <p class="sh-notif-message">{{ $data['message'] ?? 'You have a new notification.' }}</p>

                {{-- Booking action: dates updated — show the new dates --}}
                @if ($typeLabel === 'booking_action_taken' && $action === 'dates_updated')
                    <p class="sh-notif-meta" style="margin-top:4px;">
                        New check-in: <strong>{{ \Carbon\Carbon::parse($data['check_in_date'])->format('M j, Y') }}</strong>
                        &middot;
                        New check-out: <strong>{{ \Carbon\Carbon::parse($data['check_out_date'])->format('M j, Y') }}</strong>
                    </p>
                @endif

                {{-- Admin note / reason --}}
                @if (!empty($data['admin_notes']))
                    <p class="sh-notif-reason">
                        <strong>
                            @if ($typeLabel === 'booking_action_taken' && $action === 'cancelled')
                                Reason:
                            @elseif ($typeLabel === 'booking_action_taken')
                                Note from our team:
                            @elseif ($status === 'accepted')
                                Note from our team:
                            @else
                                Reason:
                            @endif
                        </strong>
                        {{ $data['admin_notes'] }}
                    </p>
                @endif

                {{-- Reference / meta line --}}
                @if (!empty($data['reference_no']))
                    <p class="sh-notif-meta">
                        Reference: {{ $data['reference_no'] }}
                        @if (!empty($data['reviewed_by']))
                            &middot; By {{ $data['reviewed_by'] }}
                        @endif
                        @if (!empty($data['submission_id']))
                            &middot; <a href="{{ route('sales.summary', $data['submission_id']) }}">View booking</a>
                        @endif
                    </p>
                @endif
            </li>
        @empty
            <li class="sh-muted">You don't have any notifications yet.</li>
        @endforelse
    </ul>

    <div style="margin-top:20px;">
        {{ $notifications->links() }}
    </div>
@endsection
