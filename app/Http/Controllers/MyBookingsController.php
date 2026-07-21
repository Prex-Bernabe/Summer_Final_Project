<?php

namespace App\Http\Controllers;

use App\Models\SalesSubmission;
use Illuminate\Http\Request;

class MyBookingsController extends Controller
{
    /**
     * GET /my-bookings
     * Lets a signed-in guest see every booking they've submitted, plus a
     * calendar highlighting their own stay dates.
     */
    public function index(Request $request)
    {
        $bookings = SalesSubmission::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        $calendarRanges = $bookings
            ->where('approval_status', '!=', 'rejected')
            ->map(fn (SalesSubmission $booking) => [
                'check_in' => $booking->check_in_date->toDateString(),
                'check_out' => $booking->check_out_date->toDateString(),
                'room_type' => $booking->room_type,
                'room_type_label' => $booking->roomTypeLabel(),
                'status' => $booking->approval_status,
            ])
            ->values();

        return view('my-bookings.index', [
            'bookings' => $bookings,
            'calendarRanges' => $calendarRanges,
        ]);
    }
}
