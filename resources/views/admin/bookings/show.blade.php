@extends('layouts.app')

@section('title', 'Review Booking ' . $submission->reference_no)

@section('content')
    <h1 class="sh-step-title">Booking {{ $submission->reference_no }}</h1>
    <p class="sh-muted">Current status: <strong>{{ ucfirst($submission->approval_status) }}</strong></p>

    <table class="sh-cost-table">
        <tr><td>Guest</td><td>{{ $submission->full_name }}</td></tr>
        <tr><td>Email</td><td>{{ $submission->email }}</td></tr>
        <tr><td>Phone</td><td>{{ $submission->phone }}</td></tr>
        <tr><td>Room</td><td>{{ $submission->roomTypeLabel() }}</td></tr>
        <tr><td>Check-in</td><td>{{ $submission->check_in_date->format('M d, Y') }}</td></tr>
        <tr><td>Check-out</td><td>{{ $submission->check_out_date->format('M d, Y') }}</td></tr>
        <tr><td>Guests / Rooms</td><td>{{ $submission->number_of_guests }} guest(s), {{ $submission->number_of_rooms }} room(s)</td></tr>
        <tr class="sh-cost-total"><td>Total Amount</td><td>&#8369;{{ number_format($submission->total_amount, 2) }}</td></tr>
    </table>

    {{-- ── SUBMITTED DOCUMENTS ───────────────────────────────────────────────── --}}
    @php
        $idDocument          = $submission->idDocument();
        $paymentProof        = $submission->paymentProof();
        $additionalDocuments = $submission->additionalDocuments();
        $allDocs             = collect();
        if ($idDocument)   { $allDocs->push(['label' => 'Valid Government ID', 'file' => $idDocument]); }
        if ($paymentProof) { $allDocs->push(['label' => 'Payment Proof / Receipt', 'file' => $paymentProof]); }
        foreach ($additionalDocuments as $doc) {
            $allDocs->push(['label' => 'Supporting Document', 'file' => $doc]);
        }
    @endphp

    <div style="margin-top:32px;">
        <h2 class="sh-step-title" style="font-size:1.15rem;margin-bottom:16px;">📎 Submitted Documents</h2>

        @if ($allDocs->isEmpty())
            <p class="sh-muted">No documents were attached to this submission.</p>
        @else
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
                @foreach ($allDocs as $entry)
                    @php
                        $file      = $entry['file'];
                        $label     = $entry['label'];
                        $url       = asset('storage/' . $file->stored_path);
                        $isImage   = str_starts_with($file->mime_type, 'image/');
                        $isPdf     = $file->mime_type === 'application/pdf';
                    @endphp
                    <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.12);border-radius:10px;padding:16px;display:flex;flex-direction:column;gap:12px;">
                        <div>
                            <span style="font-size:11px;letter-spacing:.08em;text-transform:uppercase;opacity:.6;">{{ $label }}</span>
                            <p style="margin:4px 0 0;font-size:13px;word-break:break-all;opacity:.85;">{{ $file->original_name }}</p>
                            <p style="margin:2px 0 0;font-size:11px;opacity:.5;">{{ $file->humanSize() }} &middot; {{ $file->mime_type }}</p>
                        </div>

                        @if ($isImage)
                            <a href="{{ $url }}" target="_blank" title="Click to open full size">
                                <img src="{{ $url }}"
                                     alt="{{ $label }}"
                                     style="width:100%;max-height:200px;object-fit:cover;border-radius:6px;cursor:zoom-in;border:1px solid rgba(255,255,255,0.1);">
                            </a>
                        @elseif ($isPdf)
                            <iframe src="{{ $url }}"
                                    style="width:100%;height:200px;border-radius:6px;border:1px solid rgba(255,255,255,0.1);"
                                    title="{{ $label }}">
                            </iframe>
                        @else
                            <p class="sh-muted" style="font-size:12px;">Preview not available for this file type.</p>
                        @endif

                        <a href="{{ $url }}"
                           target="_blank"
                           class="sh-btn sh-btn-secondary"
                           style="text-align:center;font-size:12px;padding:6px 12px;">
                            🔗 Open / Download
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    {{-- ── END SUBMITTED DOCUMENTS ───────────────────────────────────────────── --}}

    @if ($submission->admin_notes)
        <p class="sh-muted" style="margin-top:20px;">
            <strong>Admin notes ({{ $submission->reviewer?->name ?? 'Unknown' }}):</strong> {{ $submission->admin_notes }}
        </p>
    @endif

    @if ($submission->isPendingReview())
        <div class="sh-field-row" style="margin-top:24px;">
            <form method="POST" action="{{ route('admin.bookings.accept', $submission) }}">
                @csrf
                @method('PATCH')
                <div class="sh-field">
                    <label for="accept_admin_notes">Note for guest (optional)</label>
                    <textarea id="accept_admin_notes" name="admin_notes" rows="2" placeholder="e.g. Room upgraded, see you soon!"></textarea>
                </div>
                <button type="submit" class="sh-btn sh-btn-confirm">Accept Booking</button>
            </form>

            <form method="POST" action="{{ route('admin.bookings.reject', $submission) }}" onsubmit="return confirm('Reject this booking application?');">
                @csrf
                @method('PATCH')
                <div class="sh-field">
                    <label for="admin_notes">Reason for rejection</label>
                    <textarea id="admin_notes" name="admin_notes" rows="2" required></textarea>
                </div>
                <button type="submit" class="sh-btn sh-btn-secondary">Reject Booking</button>
            </form>
        </div>
    @endif

    <div class="sh-actions" style="margin-top:24px;">
        <a href="{{ route('admin.bookings.index') }}" class="sh-btn sh-btn-secondary">&larr; Back to Bookings</a>
    </div>
@endsection
