<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reference_no',
        'full_name',
        'email',
        'phone',
        'address',
        'id_type',
        'id_number',
        'room_type',
        'check_in_date',
        'check_out_date',
        'number_of_guests',
        'number_of_rooms',
        'special_requests',
        'add_breakfast',
        'add_airport_transfer',
        'nights',
        'room_subtotal',
        'addons_subtotal',
        'vat_amount',
        'total_amount',
        'terms_accepted',
        'signature_name',
        'status',
        'approval_status',
        'reviewed_by',
        'reviewed_at',
        'admin_notes',
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'add_breakfast' => 'boolean',
        'add_airport_transfer' => 'boolean',
        'terms_accepted' => 'boolean',
        'room_subtotal' => 'decimal:2',
        'addons_subtotal' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'reviewed_at' => 'datetime',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(SubmissionFile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The admin who accepted/rejected this booking application, if any.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPendingReview(): bool
    {
        return $this->approval_status === 'pending';
    }

    public function idDocument()
    {
        return $this->files()->where('file_type', 'id_document')->first();
    }

    public function paymentProof()
    {
        return $this->files()->where('file_type', 'payment_proof')->first();
    }

    public function additionalDocuments()
    {
        return $this->files()->where('file_type', 'additional')->get();
    }

    public function roomTypeLabel(): string
    {
        return match ($this->room_type) {
            'standard' => 'Standard Room',
            'deluxe' => 'Deluxe Room',
            'suite' => 'Suite',
            'presidential' => 'Presidential Suite',
            default => ucfirst($this->room_type),
        };
    }
}
