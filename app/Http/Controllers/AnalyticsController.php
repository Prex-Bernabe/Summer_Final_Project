<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SalesSubmission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Key Metrics
        $totalRevenue = SalesSubmission::where('approval_status', 'accepted')
            ->sum('total_amount');

        $totalBookings = SalesSubmission::count();
        $pendingBookings = SalesSubmission::where('approval_status', 'pending')->count();
        $acceptedBookings = SalesSubmission::where('approval_status', 'accepted')->count();
        $rejectedBookings = SalesSubmission::where('approval_status', 'rejected')->count();
        $totalCustomers = User::where('role', '!=', 'admin')->count();

        // Revenue by Month (Last 12 months)
        $revenueByMonth = SalesSubmission::where('approval_status', 'accepted')
            ->where('created_at', '>=', now()->subMonths(12))
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'revenue' => $item->revenue,
                ];
            });

        // Bookings by Status
        $bookingsByStatus = [
            ['status' => 'Pending', 'count' => $pendingBookings],
            ['status' => 'Accepted', 'count' => $acceptedBookings],
            ['status' => 'Rejected', 'count' => $rejectedBookings],
        ];

        // Popular Room Types
        $popularRoomTypes = SalesSubmission::where('approval_status', 'accepted')
            ->select('room_type', DB::raw('COUNT(*) as bookings'), DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('room_type')
            ->orderByDesc('bookings')
            ->get()
            ->map(function ($item) {
                return [
                    'room_type' => $item->roomTypeLabel(),
                    'bookings' => $item->bookings,
                    'revenue' => $item->revenue,
                ];
            });

        // Recent Bookings
        $recentBookings = SalesSubmission::with(['user'])
            ->latest()
            ->take(10)
            ->get();

        // Average Booking Value
        $avgBookingValue = SalesSubmission::where('approval_status', 'accepted')
            ->avg('total_amount');

        // Conversion Rate (accepted / total)
        $conversionRate = $totalBookings > 0
            ? round(($acceptedBookings / $totalBookings) * 100, 2)
            : 0;

        // Revenue by Category (from products sold)
        $revenueByCategory = Category::withCount(['products'])
            ->with(['products' => function ($query) {
                $query->select('id', 'category_id', 'name', 'price', 'stock');
            }])
            ->get()
            ->map(function ($category) {
                $categoryRevenue = $category->products->sum(function ($product) {
                    return $product->price * ($product->stock > 0 ? 1 : 0);
                });

                return [
                    'name' => $category->name,
                    'products_count' => $category->products_count,
                    'estimated_value' => $categoryRevenue,
                ];
            });

        return view('admin.analytics.index', compact(
            'totalRevenue',
            'totalBookings',
            'pendingBookings',
            'acceptedBookings',
            'rejectedBookings',
            'totalCustomers',
            'revenueByMonth',
            'bookingsByStatus',
            'popularRoomTypes',
            'recentBookings',
            'avgBookingValue',
            'conversionRate',
            'revenueByCategory'
        ));
    }
}
