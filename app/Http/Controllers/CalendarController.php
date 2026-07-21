<?php

namespace App\Http\Controllers;

use App\Models\SalesSubmission;
use App\Rules\RoomTypeDateRangeAvailable;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CalendarController extends Controller
{
    /**
     * GET /calendar/booked-dates
     * Lightweight feed used by the booking-form calendar widget so any
     * signed-in guest can see which date ranges already have bookings
     * before they pick their own stay dates. Rejected applications are
     * excluded since those dates are effectively free again. No guest
     * personal information is exposed here — room type and status only.
     *
     * Optimized: Added date range filtering and caching.
     */
    public function bookedDates(Request $request): JsonResponse
    {
        // Default to showing bookings from 3 months ago to 1 year ahead
        $startDate = $request->query('start_date')
            ? Carbon::parse($request->query('start_date'))
            : Carbon::now()->subMonths(3);

        $endDate = $request->query('end_date')
            ? Carbon::parse($request->query('end_date'))
            : Carbon::now()->addYear();

        // Cache for 10 minutes since bookings don't change frequently
        $cacheKey = 'booked_dates_'.$startDate->format('Y-m-d').'_'.$endDate->format('Y-m-d');

        $ranges = Cache::remember($cacheKey, 600, function () use ($startDate, $endDate) {
            return SalesSubmission::query()
                ->where('approval_status', '!=', 'rejected')
                ->where('check_out_date', '>=', $startDate)
                ->where('check_in_date', '<=', $endDate)
                ->select(['id', 'room_type', 'check_in_date', 'check_out_date', 'approval_status'])
                ->get()
                ->map(fn (SalesSubmission $submission) => [
                    'check_in' => $submission->check_in_date->toDateString(),
                    'check_out' => $submission->check_out_date->toDateString(),
                    // Raw slug (e.g. "standard", "deluxe") — matches the value
                    // attribute of the room_type <select> on the booking form,
                    // so the calendar widget can tell "same room type" apart
                    // from "some other room type is booked that day".
                    'room_type' => $submission->room_type,
                    'room_type_label' => $submission->roomTypeLabel(),
                    'status' => $submission->approval_status,
                ])
                ->values();
        });

        return response()->json($ranges);
    }

    /**
     * GET /calendar/room-stock
     * "Rooms left" per room type for a given date range — powers the
     * "Deluxe — 2 rooms left" text next to each option in the Room Type
     * dropdown on the booking form.
     *
     * Query params:
     *   types[]    room type slugs to check (e.g. types[]=standard&types[]=deluxe).
     *              Pass every slug that appears in the <select> so types
     *              with zero bookings still correctly report full stock.
     *   check_in   optional, defaults to today.
     *   check_out  optional, defaults to the day after check_in.
     *
     * Uses the exact same overlap logic and ROOM_STOCK constant as
     * RoomTypeDateRangeAvailable, so the number shown here always matches
     * what the booking form will actually allow.
     */
    public function roomStock(Request $request): JsonResponse
    {
        $types = array_filter((array) $request->query('types', []));

        $checkIn = $request->query('check_in')
            ? Carbon::parse($request->query('check_in'))->startOfDay()
            : Carbon::today();

        $checkOut = $request->query('check_out')
            ? Carbon::parse($request->query('check_out'))->startOfDay()
            : $checkIn->copy()->addDay();

        $stock = collect($types)->mapWithKeys(function (string $roomType) use ($checkIn, $checkOut) {
            $booked = SalesSubmission::query()
                ->where('room_type', $roomType)
                ->where('approval_status', '!=', 'rejected')
                ->where('check_in_date', '<', $checkOut)
                ->where('check_out_date', '>', $checkIn)
                ->count();

            $left = max(0, RoomTypeDateRangeAvailable::ROOM_STOCK - $booked);

            return [$roomType => $left];
        });

        return response()->json([
            'room_stock' => RoomTypeDateRangeAvailable::ROOM_STOCK,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'rooms_left' => $stock,
        ]);
    }

    /**
     * GET /admin/calendar
     * Full calendar page for hotel staff — every booking application is
     * plotted visually so admins can see occupancy at a glance instead
     * of scanning a table.
     */
    public function adminIndex(Request $request)
    {
        return view('admin.calendar.index');
    }

    /**
     * GET /admin/calendar/data
     * Detailed feed for the admin calendar — includes the reference
     * number and guest name, since only staff can see this page.
     *
     * Optimized: Added date range filtering and caching.
     */
    public function adminData(Request $request): JsonResponse
    {
        // Default to showing bookings from 3 months ago to 1 year ahead
        $startDate = $request->query('start_date')
            ? Carbon::parse($request->query('start_date'))
            : Carbon::now()->subMonths(3);

        $endDate = $request->query('end_date')
            ? Carbon::parse($request->query('end_date'))
            : Carbon::now()->addYear();

        // Cache for 5 minutes since admin calendar doesn't change frequently
        $cacheKey = 'admin_calendar_'.$startDate->format('Y-m-d').'_'.$endDate->format('Y-m-d');

        $ranges = Cache::remember($cacheKey, 300, function () use ($startDate, $endDate) {
            return SalesSubmission::query()
                ->where('check_out_date', '>=', $startDate)
                ->where('check_in_date', '<=', $endDate)
                ->select(['id', 'reference_no', 'full_name', 'room_type', 'check_in_date', 'check_out_date', 'approval_status'])
                ->orderBy('check_in_date')
                ->get()
                ->map(fn (SalesSubmission $submission) => [
                    'check_in' => $submission->check_in_date->toDateString(),
                    'check_out' => $submission->check_out_date->toDateString(),
                    'room_type' => $submission->room_type,
                    'room_type_label' => $submission->roomTypeLabel(),
                    'status' => $submission->approval_status,
                    'reference_no' => $submission->reference_no,
                    'guest' => $submission->full_name,
                ])
                ->values();
        });

        return response()->json($ranges);
    }
}
