<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BarberResource;
use App\Services\BarberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    protected BarberService $barberService;

    public function __construct(BarberService $barberService)
    {
        $this->barberService = $barberService;
    }

    /**
     * GET /barbers
     * Retrieve all active barbers.
     */
    public function index(): JsonResponse
    {
        $barbers = $this->barberService->getActiveBarbers();

        return response()->json([
            'barbers' => BarberResource::collection($barbers),
        ], 200);
    }

    /**
     * GET /barbers/{id}
     * Retrieve details of a specific barber.
     */
    public function show(int $id): JsonResponse
    {
        $barber = $this->barberService->getBarberDetails($id);

        return response()->json([
            'barber' => new BarberResource($barber),
        ], 200);
    }

    /**
     * GET /barbers/{id}/available-slots
     * Retrieve available time slots for a specific barber, date, and service.
     */
    public function getAvailableSlots(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
        ], [
            'date.required' => 'Tanggal wajib diisi.',
            'date.date_format' => 'Format tanggal harus YYYY-MM-DD.',
            'service_id.required' => 'Layanan wajib dipilih.',
            'service_id.exists' => 'Layanan tidak ditemukan.',
        ]);

        $slots = $this->barberService->getAvailableSlots(
            $id,
            $request->query('date'),
            $request->query('service_id')
        );

        return response()->json([
            'date' => $request->query('date'),
            'slots' => $slots,
        ], 200);
    }
}
