<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    /** @use HasFactory<\Database\Factories\ContactMessageFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sales_submission_id',
        'subject',
        'message',
        'is_read',
        'request_type',
        'refund_status',
        'refund_notes',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Whether this message is a refund request.
     */
    public function isRefundRequest(): bool
    {
        return $this->request_type === 'refund';
    }

    /**
     * Whether this message is a date-change request.
     */
    public function isDateChangeRequest(): bool
    {
        return $this->request_type === 'date_change';
    }

    /**
     * Human-readable label for the request type.
     */
    public function requestTypeLabel(): string
    {
        return match ($this->request_type) {
            'refund'      => 'Refund Request',
            'date_change' => 'Date Change Request',
            default       => 'General Enquiry',
        };
    }

    /**
     * CSS pill modifier that matches the design system for this request type.
     */
    public function requestTypePillClass(): string
    {
        return match ($this->request_type) {
            'refund'      => 'sh-pill-rejected',
            'date_change' => 'sh-pill-pending',
            default       => 'sh-pill-accepted',
        };
    }

    /**
     * The customer who sent this message.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The booking this message relates to (optional).
     */
    public function salesSubmission(): BelongsTo
    {
        return $this->belongsTo(SalesSubmission::class);
    }
}
