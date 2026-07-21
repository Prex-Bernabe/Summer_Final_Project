<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Notifications\BookingCreated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * GET /api/bookings
     * List the authenticated user's own bookings (admins see everyone's).
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Booking::class);

        $user = $request->user();

        $bookings = Booking::with('user')
            ->when($user->role !== 'admin', fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->paginate(15);

        return response()->json(BookingResource::collection($bookings));
    }

    /**
     * POST /api/bookings
     * Create a booking for the authenticated user and notify them.
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $this->authorize('create', Booking::class);

        $booking = $request->user()->bookings()->create($request->validated());

        $booking->load('user');

        $booking->user->notify(new BookingCreated($booking));

        return response()->json(
            new BookingResource($booking),
            201
        );
    }

    /**
     * GET /api/bookings/{booking}
     * Show a single booking — only its owner (or an admin) may view it.
     */
    public function show(Booking $booking): JsonResponse
    {
        $this->authorize('view', $booking);

        return response()->json(new BookingResource($booking->load('user')));
    }

    /**
     * PUT/PATCH /api/bookings/{booking}
     * Update a booking — only its owner (or an admin) may update it.
     */
    public function update(UpdateBookingRequest $request, Booking $booking): JsonResponse
    {
        $this->authorize('update', $booking);

        $booking->update($request->validated());

        return response()->json(new BookingResource($booking->load('user')));
    }

    /**
     * DELETE /api/bookings/{booking}
     * Cancel/remove a booking — only its owner (or an admin) may delete it.
     */
    public function destroy(Booking $booking): JsonResponse
    {
        $this->authorize('delete', $booking);

        $booking->delete();

        return response()->json(['message' => 'Booking deleted successfully.']);
    }
}
