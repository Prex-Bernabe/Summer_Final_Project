<?php

use App\Http\Controllers\SalesSubmissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SUBO HOTEL - Sales Submission Wizard Routes
|--------------------------------------------------------------------------
| Add this block into your existing routes/web.php (merge, don't replace).
| Demonstrates parameterized routing via the {step} and {submission}
| route parameters.
|
| The whole group now requires an authenticated guest — visitors are sent
| through the landing page (/) to sign in, register, or reset their
| password first (see auth_web_routes.php) before they can start or
| resume a booking.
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
