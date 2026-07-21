<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function updateStatus(Request $request, $id)
    {
        // CHECK IF USER IS LOGGED IN AND ADMIN
        $user = Auth::user();

        if (! $user || $user->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        // FIND BOOKING
        $booking = Booking::findOrFail($id);

        // VALIDATE INPUT
        $request->validate([
            'status' => 'required|in:confirmed,cancelled',
            'reason' => 'required|string',
        ]);

        // UPDATE BOOKING
        $booking->status = $request->status;
        $booking->reason = $request->reason;
        $booking->save();

        return response()->json([
            'message' => 'Booking updated successfully',
            'booking' => $booking,
        ]);
    }
}
