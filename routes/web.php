<?php

use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyBookingsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesSubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SUBO HOTEL
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| 1. SUBO HOTEL - Landing & Authentication Routes (auth_web_routes.php)
|--------------------------------------------------------------------------
*/

// Public landing page — "Welcome to Subo Hotel"
Route::get('/', [AuthController::class, 'welcome'])->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // OTP Verification Routes
    Route::get('/otp/verify', [AuthController::class, 'showOtpVerification'])->name('otp.verify.show');
    Route::post('/otp/verify', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/otp/resend', [AuthController::class, 'resendOtp'])->name('otp.resend');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


/*
|--------------------------------------------------------------------------
| 2. SUBO HOTEL - Sales Submission Wizard Routes (sales_web_routes.php)
|--------------------------------------------------------------------------
*/

Route::prefix('sales')->name('sales.')->middleware('auth')->group(function () {
    Route::get('/start', [SalesSubmissionController::class, 'start'])->name('start');

    Route::get('/step/{step}', [SalesSubmissionController::class, 'showStep'])
        ->whereNumber('step')
        ->name('step.show');

    Route::post('/step/{step}', [SalesSubmissionController::class, 'storeStep'])
        ->whereNumber('step')
        ->name('step.store');

    Route::get('/{submission}/summary', [SalesSubmissionController::class, 'summary'])
        ->name('summary');
});


/*
|--------------------------------------------------------------------------
| 3. SUBO HOTEL - Product Catalog Routes (catalog_web_routes.php)
|--------------------------------------------------------------------------
| IMPORTANT ORDERING NOTE:
| The admin-only group (create/store/edit/update/destroy) MUST be
| registered BEFORE the public group (index/show). 'show' binds to the
| wildcard /{category} and /{product} segments — if it were registered
| first, a request to /categories/create would be matched by that
| wildcard route (treating "create" as a slug) before ever reaching the
| real 'create' route, causing a false 404.
*/

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class)
        ->except(['index', 'show']);

    Route::resource('products', ProductController::class)
        ->except(['index', 'show']);
});

Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class)
        ->only(['index', 'show']);

    Route::resource('products', ProductController::class)
        ->only(['index', 'show']);
});


/*
|--------------------------------------------------------------------------
| 4. SUBO HOTEL - Admin Booking Approval Routes (admin_web_routes.php)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{submission}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{submission}/accept', [AdminBookingController::class, 'accept'])->name('bookings.accept');
    Route::patch('/bookings/{submission}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
    Route::patch('/bookings/{submission}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::patch('/bookings/{submission}/update-dates', [AdminBookingController::class, 'updateDates'])->name('bookings.update-dates');

    // Visual calendar of every booking application (see calendar_web_routes.php).
    Route::get('/calendar', [CalendarController::class, 'adminIndex'])->name('calendar.index');
    Route::get('/calendar/data', [CalendarController::class, 'adminData'])->name('calendar.data');

    // Customer messages inbox.
    Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/read-all', [ContactMessageController::class, 'markAllAsRead'])->name('messages.read-all');
    Route::get('/messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
    Route::patch('/messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
    Route::patch('/messages/{message}/confirm-refund', [ContactMessageController::class, 'confirmRefund'])->name('messages.confirm-refund');

    // Admin email to customers.
    Route::get('/emails/compose', [\App\Http\Controllers\AdminEmailController::class, 'compose'])->name('emails.compose');
    Route::post('/emails/send', [\App\Http\Controllers\AdminEmailController::class, 'send'])->name('emails.send');
});

/*
|--------------------------------------------------------------------------
| 4b. SUBO HOTEL - Booking Calendar & My Bookings Routes (calendar_web_routes.php)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/calendar/booked-dates', [CalendarController::class, 'bookedDates'])->name('calendar.booked-dates');
    Route::get('/calendar/room-stock', [CalendarController::class, 'roomStock'])->name('calendar.room-stock');
    Route::get('/my-bookings', [MyBookingsController::class, 'index'])->name('my-bookings.index');

    // Customer contact / message-to-admin.
    Route::get('/contact', [ContactMessageController::class, 'create'])->name('contact.create');
    Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');
});

/*
|--------------------------------------------------------------------------
| 5. SUBO HOTEL - Guest Notifications Routes (notifications_web_routes.php)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::patch('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    Route::patch('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
});

/*
|--------------------------------------------------------------------------
| 6. LARAVEL BREEZE - Profile & Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});