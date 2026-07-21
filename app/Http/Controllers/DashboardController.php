<?php

namespace App\Http\Controllers;

use App\Models\SalesSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    /**
     * GET /dashboard
     * Hotel staff land on a stats overview (total bookings, total
     * registered users, and a quick breakdown by approval status).
     * Guests have no use for this screen — they're sent to the booking
     * wizard instead, same as the post-login redirect does.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user || $user->role !== 'admin') {
            return redirect()->route('sales.start');
        }

        // Optimized: Cache dashboard stats for 5 minutes and use single aggregated query
        $stats = Cache::remember('dashboard_stats', 300, function () {
            $bookingsData = SalesSubmission::selectRaw("
                COUNT(*) as total_bookings,
                COUNT(CASE WHEN approval_status = 'pending' THEN 1 END) as pending_bookings,
                COUNT(CASE WHEN approval_status = 'accepted' THEN 1 END) as accepted_bookings,
                COUNT(CASE WHEN approval_status = 'rejected' THEN 1 END) as rejected_bookings
            ")->first();

            return [
                'total_bookings' => (int) $bookingsData->total_bookings,
                'total_users' => User::count(),
                'pending_bookings' => (int) $bookingsData->pending_bookings,
                'accepted_bookings' => (int) $bookingsData->accepted_bookings,
                'rejected_bookings' => (int) $bookingsData->rejected_bookings,
            ];
        });

        return view('dashboard', ['stats' => $stats]);
    }
}
