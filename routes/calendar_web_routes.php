<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyBookingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SUBO HOTEL - Booking Calendar & Dashboard Routes
|--------------------------------------------------------------------------
| Already merged into routes/web.php — kept here for reference, same as
| the other *_web_routes.php files in this folder.
|
| - /dashboard              admin-only stats screen (total bookings, total users)
| - /my-bookings            a signed-in guest's own bookings + calendar
| - /calendar/booked-dates  JSON feed of existing bookings (any signed-in user)
| - /calendar/room-stock    JSON feed of "rooms left" per room type (any signed-in user)
| - /admin/calendar         full visual calendar of every booking (staff only)
| - /admin/calendar/data    detailed JSON feed for the admin calendar (staff only)
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/calendar/booked-dates', [CalendarController::class, 'bookedDates'])->name('calendar.booked-dates');
    Route::get('/calendar/room-stock', [CalendarController::class, 'roomStock'])->name('calendar.room-stock');
    Route::get('/my-bookings', [MyBookingsController::class, 'index'])->name('my-bookings.index');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/calendar', [CalendarController::class, 'adminIndex'])->name('calendar.index');
    Route::get('/calendar/data', [CalendarController::class, 'adminData'])->name('calendar.data');
});
