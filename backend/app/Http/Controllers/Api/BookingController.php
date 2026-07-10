<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreBookingRequest;
use App\Http\Requests\Api\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if ($user->role === 'barber') {
            $bookings = $this->bookingService->getBarberBookings($user->id);
        } else {
            $bookings = $this->bookingService->getCustomerBookings($user->id);
        }

        return response()->json([
            'bookings' => BookingResource::collection($bookings),
        ], 200);
    }

    /**
     * GET /bookings/{id}
     * Retrieve details of a specific booking.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $booking = $this->bookingService->getBookingDetailsWithUserRole($id, $user);

        return response()->json([
            'booking' => new BookingResource($booking),
        ], 200);
    }

    /**
     * POST /bookings
     * Place a new booking.
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $customerId = $request->user()->id;
        $booking = $this->bookingService->createBooking($customerId, $request->validated());

        return response()->json([
            'message' => 'Reservasi berhasil dibuat.',
            'booking' => new BookingResource($booking),
        ], 201);
    }

    /**
     * PUT /bookings/{id}
     * Update/reschedule an existing booking.
     */
    public function update(UpdateBookingRequest $request, int $id): JsonResponse
    {
        $customerId = $request->user()->id;
        $booking = $this->bookingService->updateBooking($id, $customerId, $request->validated());

        return response()->json([
            'message' => 'Reservasi berhasil diperbarui.',
            'booking' => new BookingResource($booking),
        ], 200);
    }

    /**
     * DELETE /bookings/{id}
     * Cancel an existing booking.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $customerId = $request->user()->id;
        $booking = $this->bookingService->cancelBooking($id, $customerId);

        return response()->json([
            'message' => 'Reservasi berhasil dibatalkan.',
            'booking' => new BookingResource($booking),
        ], 200);
    }

    /**
     * PUT /bookings/{id}/status
     * Update booking status (for barbers).
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $userId = $request->user()->id;
        $booking = $this->bookingService->updateBookingStatus($id, $request->input('status'), $userId);

        return response()->json([
            'message' => 'Status reservasi berhasil diperbarui.',
            'booking' => new BookingResource($booking),
        ], 200);
    }
}
