@extends('layouts.app')

@section('title', 'Review Moderation')

@section('content')
    <div class="sh-actions" style="justify-content:space-between;align-items:center;">
        <div>
            <h1 class="sh-step-title">⭐ Review Moderation</h1>
            <p class="sh-step-subtitle">Approve or reject customer reviews before they appear publicly.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="sh-alert sh-alert-success" style="margin:20px 0;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter tabs --}}
    <div class="sh-actions" style="margin:16px 0;">
        <a href="{{ route('admin.reviews.index') }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'pending' ? 'sh-btn-active' : '' }}">
            Pending ({{ $pendingCount }})
        </a>
        <a href="{{ route('admin.reviews.index', ['filter' => 'approved']) }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'approved' ? 'sh-btn-active' : '' }}">
            Approved
        </a>
        <a href="{{ route('admin.reviews.index', ['filter' => 'all']) }}"
           class="sh-btn sh-btn-secondary {{ $filter === 'all' ? 'sh-btn-active' : '' }}">
            All Reviews
        </a>
    </div>

    <ul class="sh-notif-list">
        @forelse ($reviews as $review)
            <li class="sh-notif-item {{ $review->isPending() ? 'is-unread' : '' }}">
                <div class="sh-notif-item-top">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                        @if ($review->isPending())
                            <span class="sh-pill sh-pill-pending">Pending Review</span>
                        @else
                            <span class="sh-pill sh-pill-success">Approved</span>
                        @endif
                        <div style="font-size:20px;">{{ $review->stars }}</div>
                        <strong style="font-size:14px;">{{ $review->product->name }}</strong>
                        <span class="sh-muted" style="font-size:12px;">by {{ $review->user->name }}</span>
                        <span class="sh-muted" style="font-size:12px;">{{ $review->created_at->diffForHumans() }}</span>
                    </div>

                    <div style="display:flex;gap:8px;">
                        @if ($review->isPending())
                            <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="sh-btn sh-btn-primary" style="padding:4px 12px;font-size:12px;">
                                    Approve
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                              onsubmit="return confirm('Are you sure you want to delete this review?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sh-btn sh-btn-danger" style="padding:4px 12px;font-size:12px;">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>

                @if ($review->comment)
                    <div style="margin-top:12px;padding:16px;background:#f9fafb;border-radius:8px;border-left:4px solid #4f46e5;">
                        <p style="margin:0;color:#374151;line-height:1.6;">{{ $review->comment }}</p>
                    </div>
                @endif

                <div style="margin-top:12px;display:flex;gap:16px;font-size:12px;color:#6b7280;">
                    <span>📧 {{ $review->user->email }}</span>
                    @if ($review->booking)
                        <span>🎫 Booking: {{ $review->booking->reference_no }}</span>
                    @endif
                    @if ($review->is_approved && $review->approver)
                        <span>✅ Approved by {{ $review->approver->name }}</span>
                    @endif
                </div>
            </li>
        @empty
            <li style="padding:60px 20px;text-align:center;color:#6b7280;">
                <div style="font-size:48px;margin-bottom:16px;">⭐</div>
                <p style="font-size:16px;margin:0;">
                    @if ($filter === 'pending')
                        No pending reviews at the moment.
                    @elseif ($filter === 'approved')
                        No approved reviews yet.
                    @else
                        No reviews have been submitted yet.
                    @endif
                </p>
            </li>
        @endforelse
    </ul>

    {{-- Pagination --}}
    @if ($reviews->hasPages())
        <div style="margin-top:30px;">
            {{ $reviews->links() }}
        </div>
    @endif

    <style>
        .sh-btn-active {
            background: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
        .sh-btn-danger {
            background: #ef4444;
            color: white;
            border: 1px solid #ef4444;
        }
        .sh-btn-danger:hover {
            background: #dc2626;
        }
        .sh-notif-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        .sh-notif-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 12px;
            transition: box-shadow 0.2s;
        }
        .sh-notif-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .sh-notif-item.is-unread {
            background: #fef3c7;
            border-color: #fbbf24;
        }
        .sh-notif-item-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
        }
    </style>
@endsection
