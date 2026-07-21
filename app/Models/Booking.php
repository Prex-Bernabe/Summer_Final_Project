<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    /**
     * Status values a booking may hold.
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id',
        'booking_number',
        'room_type',
        'check_in',
        'check_out',
        'guests',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->booking_number)) {
                $booking->booking_number = 'BKG-' . strtoupper(Str::random(8));
            }

            if (empty($booking->status)) {
                $booking->status = self::STATUS_PENDING;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}