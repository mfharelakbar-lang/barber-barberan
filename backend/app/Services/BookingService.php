<?php

namespace App\Services;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\Service;
use App\Repositories\Contracts\BookingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    protected BookingRepositoryInterface $bookingRepository;

    public function __construct(BookingRepositoryInterface $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * Get bookings for a specific customer.
     */
    public function getCustomerBookings(int $customerId)
    {
        return $this->bookingRepository->getBookingsByCustomer($customerId);
    }

    /**
     * Get details of a specific booking.
     */
    public function getBookingDetails(int $id, int $customerId)
    {
        $booking = $this->bookingRepository->getBookingWithDetails($id);

        // Authorize that the booking belongs to this customer
        if ($booking->customer_id !== $customerId) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        return $booking;
    }

    /**
     * Create a new booking with strict validation and database transactions to avoid race conditions.
     */
    public function createBooking(int $customerId, array $data)
    {
        return DB::transaction(function () use ($customerId, $data) {
            $barberId = $data['barber_id'];
            $serviceId = $data['service_id'];
            $bookingDate = $data['booking_date'];
            $bookingTime = $data['booking_time'];
            $notes = $data['notes'] ?? null;

            // 1. Get Service details
            $service = Service::find($serviceId);
            if (!$service) {
                throw ValidationException::withMessages(['service_id' => ['Layanan tidak ditemukan.']]);
            }
            $duration = $service->duration;

            // 2. Validate booking date is not in the past
            $date = Carbon::parse($bookingDate);
            if ($date->isPast() && !$date->isToday()) {
                throw ValidationException::withMessages(['booking_date' => ['Tanggal booking tidak boleh hari yang sudah lewat.']]);
            }

            // 3. Lock existing bookings on this date for the selected barber to prevent race conditions
            // Using lockForUpdate() ensures other concurrent transactions wait until this completes
            $existingBookings = Booking::where('barber_id', $barberId)
                ->whereDate('booking_date', $bookingDate)
                ->where('status', '!=', 'Cancelled')
                ->lockForUpdate()
                ->get();

            // 4. Calculate proposed booking times
            $slotStart = Carbon::parse($bookingDate . ' ' . $bookingTime);
            $slotEnd = $slotStart->copy()->addMinutes($duration);

            // A. Check if the booking is in the past (if booking is today)
            if ($date->isToday() && $slotStart->isBefore(Carbon::now())) {
                throw ValidationException::withMessages(['booking_time' => ['Jam booking sudah terlewat.']]);
            }

            // 5. Get Shop Business Hours
            $dayOfWeek = $date->format('l');
            $businessHour = BusinessHour::where('day', $dayOfWeek)->first();
            if (!$businessHour || !$businessHour->is_open) {
                throw ValidationException::withMessages(['booking_date' => ['Barbershop tutup pada hari ini.']]);
            }

            // 6. Get Barber Working Schedule & Status
            $barber = Barber::find($barberId);
            if (!$barber || $barber->status !== 'active') {
                throw ValidationException::withMessages(['barber_id' => ['Barber tidak aktif atau tidak ditemukan.']]);
            }

            $schedule = $barber->workingSchedules()->where('day', $dayOfWeek)->first();
            if (!$schedule || !$schedule->is_active) {
                throw ValidationException::withMessages(['booking_date' => ['Barber tidak bekerja pada hari ini.']]);
            }

            // 7. Check if barber is on holiday
            $isHoliday = $barber->holidays()->whereDate('holiday_date', $bookingDate)->exists();
            if ($isHoliday) {
                throw ValidationException::withMessages(['booking_date' => ['Barber sedang libur pada tanggal ini.']]);
            }

            // 8. Verify slot falls within the intersection window
            $startWindow = Carbon::parse($bookingDate . ' ' . max($businessHour->open_time, $schedule->start_time));
            $endWindow = Carbon::parse($bookingDate . ' ' . min($businessHour->close_time, $schedule->end_time));

            if ($slotStart->isBefore($startWindow) || $slotEnd->isAfter($endWindow)) {
                throw ValidationException::withMessages(['booking_time' => ['Waktu booking di luar jam kerja barber atau jam operasional toko.']]);
            }

            // 9. Re-verify overlap in memory with locked bookings
            foreach ($existingBookings as $booking) {
                $bookingStart = Carbon::parse($bookingDate . ' ' . $booking->booking_time);
                $bookingEnd = Carbon::parse($bookingDate . ' ' . $booking->end_time);

                if ($slotStart->isBefore($bookingEnd) && $slotEnd->isAfter($bookingStart)) {
                    throw ValidationException::withMessages(['booking_time' => ['Slot waktu ini sudah dipesan oleh pelanggan lain.']]);
                }
            }

            // 10. Generate booking code & save booking
            $bookingCode = 'BKB-' . $date->format('Ymd') . '-' . strtoupper(Str::random(5));

            return Booking::create([
                'booking_code' => $bookingCode,
                'customer_id' => $customerId,
                'barber_id' => $barberId,
                'service_id' => $serviceId,
                'booking_date' => $bookingDate,
                'booking_time' => $bookingTime,
                'end_time' => $slotEnd->format('H:i:s'),
                'status' => 'Confirmed', // Automatically confirm customer booking
                'notes' => $notes,
            ]);
        });
    }

    /**
     * Reschedule/Update a booking.
     */
    public function updateBooking(int $id, int $customerId, array $data)
    {
        return DB::transaction(function () use ($id, $customerId, $data) {
            $booking = $this->bookingRepository->find($id);

            if ($booking->customer_id !== $customerId) {
                abort(403, 'Aksi tidak diizinkan.');
            }

            if ($booking->status === 'Completed' || $booking->status === 'Cancelled') {
                throw ValidationException::withMessages(['status' => ['Tidak dapat mengubah booking yang sudah selesai atau batal.']]);
            }

            $barberId = $data['barber_id'] ?? $booking->barber_id;
            $serviceId = $data['service_id'] ?? $booking->service_id;
            $bookingDate = $data['booking_date'] ?? $booking->booking_date->format('Y-m-d');
            $bookingTime = $data['booking_time'] ?? $booking->booking_time;
            $notes = $data['notes'] ?? $booking->notes;

            // 1. Get Service details
            $service = Service::find($serviceId);
            if (!$service) {
                throw ValidationException::withMessages(['service_id' => ['Layanan tidak ditemukan.']]);
            }
            $duration = $service->duration;

            // 2. Validate booking date is not in the past
            $date = Carbon::parse($bookingDate);
            if ($date->isPast() && !$date->isToday()) {
                throw ValidationException::withMessages(['booking_date' => ['Tanggal booking tidak boleh hari yang sudah lewat.']]);
            }

            // 3. Lock bookings on this date for the barber (excluding this booking itself)
            $existingBookings = Booking::where('barber_id', $barberId)
                ->whereDate('booking_date', $bookingDate)
                ->where('id', '!=', $id)
                ->where('status', '!=', 'Cancelled')
                ->lockForUpdate()
                ->get();

            // 4. Calculate proposed booking times
            $slotStart = Carbon::parse($bookingDate . ' ' . $bookingTime);
            $slotEnd = $slotStart->copy()->addMinutes($duration);

            if ($date->isToday() && $slotStart->isBefore(Carbon::now())) {
                throw ValidationException::withMessages(['booking_time' => ['Jam booking sudah terlewat.']]);
            }

            // 5. Get Shop Business Hours
            $dayOfWeek = $date->format('l');
            $businessHour = BusinessHour::where('day', $dayOfWeek)->first();
            if (!$businessHour || !$businessHour->is_open) {
                throw ValidationException::withMessages(['booking_date' => ['Barbershop tutup pada hari ini.']]);
            }

            // 6. Get Barber Working Schedule
            $barber = Barber::find($barberId);
            if (!$barber || $barber->status !== 'active') {
                throw ValidationException::withMessages(['barber_id' => ['Barber tidak aktif atau tidak ditemukan.']]);
            }

            $schedule = $barber->workingSchedules()->where('day', $dayOfWeek)->first();
            if (!$schedule || !$schedule->is_active) {
                throw ValidationException::withMessages(['booking_date' => ['Barber tidak bekerja pada hari ini.']]);
            }

            // 7. Check Holiday
            $isHoliday = $barber->holidays()->whereDate('holiday_date', $bookingDate)->exists();
            if ($isHoliday) {
                throw ValidationException::withMessages(['booking_date' => ['Barber sedang libur pada tanggal ini.']]);
            }

            // 8. Verify intersection window
            $startWindow = Carbon::parse($bookingDate . ' ' . max($businessHour->open_time, $schedule->start_time));
            $endWindow = Carbon::parse($bookingDate . ' ' . min($businessHour->close_time, $schedule->end_time));

            if ($slotStart->isBefore($startWindow) || $slotEnd->isAfter($endWindow)) {
                throw ValidationException::withMessages(['booking_time' => ['Waktu booking di luar jam kerja barber atau jam operasional toko.']]);
            }

            // 9. Re-verify overlap
            foreach ($existingBookings as $exBooking) {
                $bookingStart = Carbon::parse($bookingDate . ' ' . $exBooking->booking_time);
                $bookingEnd = Carbon::parse($bookingDate . ' ' . $exBooking->end_time);

                if ($slotStart->isBefore($bookingEnd) && $slotEnd->isAfter($bookingStart)) {
                    throw ValidationException::withMessages(['booking_time' => ['Slot waktu ini sudah dipesan oleh pelanggan lain.']]);
                }
            }

            // Update details
            $booking->update([
                'barber_id' => $barberId,
                'service_id' => $serviceId,
                'booking_date' => $bookingDate,
                'booking_time' => $bookingTime,
                'end_time' => $slotEnd->format('H:i:s'),
                'notes' => $notes,
            ]);

            return $booking;
        });
    }

    /**
     * Cancel a booking.
     */
    public function cancelBooking(int $id, int $customerId)
    {
        $booking = $this->bookingRepository->find($id);

        if ($booking->customer_id !== $customerId) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if ($booking->status === 'Completed' || $booking->status === 'Cancelled') {
            throw ValidationException::withMessages(['status' => ['Tidak dapat membatalkan booking yang sudah selesai atau batal.']]);
        }

        $booking->update([
            'status' => 'Cancelled',
        ]);

        return $booking;
    }

    /**
     * Get bookings for a specific barber.
     */
    public function getBarberBookings(int $userId)
    {
        $barber = Barber::where('user_id', $userId)->first();
        if (!$barber) {
            return collect();
        }
        return $this->bookingRepository->getBookingsByBarber($barber->id);
    }

    /**
     * Get booking details authorizing both customer and barber.
     */
    public function getBookingDetailsWithUserRole(int $id, $user)
    {
        $booking = $this->bookingRepository->getBookingWithDetails($id);
        
        if ($user->role === 'barber') {
            $barber = Barber::where('user_id', $user->id)->first();
            if (!$barber || $booking->barber_id !== $barber->id) {
                abort(403, 'Aksi tidak diizinkan.');
            }
        } else {
            if ($booking->customer_id !== $user->id) {
                abort(403, 'Aksi tidak diizinkan.');
            }
        }

        return $booking;
    }

    /**
     * Update status of a booking by the barber.
     */
    public function updateBookingStatus(int $id, string $status, int $userId)
    {
        $booking = $this->bookingRepository->find($id);
        $barber = Barber::where('user_id', $userId)->first();

        if (!$barber || $booking->barber_id !== $barber->id) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if (!in_array($status, ['Pending', 'Confirmed', 'Waiting', 'On Progress', 'Completed', 'Cancelled'])) {
            throw ValidationException::withMessages(['status' => ['Status tidak valid.']]);
        }

        $booking->update([
            'status' => $status,
        ]);

        return $booking;
    }
}
