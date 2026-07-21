<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Any authenticated user may view their own list of bookings.
     * The controller is responsible for scoping the query to the
     * current user — this just gates access to the endpoint itself.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * A user may view a booking only if they own it (admins may view any).
     */
    public function view(User $user, Booking $booking): bool
    {
        return $user->role === 'admin' || $user->id === $booking->user_id;
    }

    /**
     * Any authenticated user may create a booking for themselves.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * A user may update a booking only if they own it (admins may update any).
     * Once a booking is cancelled it can no longer be edited by its owner.
     */
    public function update(User $user, Booking $booking): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->id === $booking->user_id
            && $booking->status !== Booking::STATUS_CANCELLED;
    }

    /**
     * A user may delete/cancel a booking only if they own it (admins may delete any).
     */
    public function delete(User $user, Booking $booking): bool
    {
        return $user->role === 'admin' || $user->id === $booking->user_id;
    }
}
