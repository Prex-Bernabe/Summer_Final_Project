<?php

/*
|--------------------------------------------------------------------------
| Rooms feature — paste this block into your existing routes/web.php
|--------------------------------------------------------------------------
| 1. Add this import near the top of routes/web.php, next to your other
|    "use App\Http\Controllers\..." lines:
|
|        use App\Http\Controllers\RoomController;
|
| 2. Add these two routes anywhere with your other public routes
|    (they don't require auth, so guests can browse rooms too):
*/

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{category}', [RoomController::class, 'show'])->name('rooms.category');
