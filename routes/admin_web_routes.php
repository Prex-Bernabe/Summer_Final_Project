<?php

use App\Http\Controllers\AdminBookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SUBO HOTEL - Admin Booking Approval Routes
|--------------------------------------------------------------------------
| Add this block into your existing routes/web.php (merge, don't replace).
|
| Admin staff sign in through the SAME /login form as guests (see
| auth_web_routes.php) — AuthController redirects them here automatically
| based on their 'role' column instead of into the guest booking wizard.
| The 'admin' middleware alias must be registered (see README section on
| registering EnsureUserIsAdmin).
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{submission}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{submission}/accept', [AdminBookingController::class, 'accept'])->name('bookings.accept');
    Route::patch('/bookings/{submission}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
});
