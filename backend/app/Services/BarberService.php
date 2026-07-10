<?php

namespace App\Services;

use App\Models\BusinessHour;
use App\Models\Service;
use App\Models\Booking;
use App\Repositories\Contracts\BarberRepositoryInterface;
use Carbon\Carbon;

class BarberService
{
    protected BarberRepositoryInterface $barberRepository;

    public function __construct(BarberRepositoryInterface $barberRepository)
    {
        $this->barberRepository = $barberRepository;
    }

    /**
     * Get all active barbers.
     */
    public function getActiveBarbers()
    {
        return $this->barberRepository->getAllActiveWithUser();
    }

    /**
     * Get specific barber details.
     */
    public function getBarberDetails($id)
    {
        return $this->barberRepository->getBarberWithUser($id);
    }

    /**
     * Calculate available booking slots for a barber on a specific date.
     */
    public function getAvailableSlots(int $barberId, string $dateString, int $serviceId): array
    {
        // 1. Get Service
        $service = Service::find($serviceId);
        if (!$service) {
            return [];
        }
        $duration = $service->duration; // in minutes

        // 2. Parse Date
        try {
            $date = Carbon::parse($dateString);
        } catch (\Exception $e) {
            return [];
        }

        // Prevent selecting past dates
        if ($date->isPast() && !$date->isToday()) {
            return [];
        }

        $dayOfWeek = $date->format('l'); // Monday, Tuesday, etc.

        // 3. Check Shop Business Hours
        $businessHour = BusinessHour::where('day', $dayOfWeek)->first();
        if (!$businessHour || !$businessHour->is_open) {
            return [];
        }

        // 4. Check Barber Working Schedule & Status
        $barber = $this->barberRepository->find($barberId);
        if ($barber->status !== 'active') {
            return [];
        }

        $schedule = $barber->workingSchedules()->where('day', $dayOfWeek)->first();
        if (!$schedule || !$schedule->is_active) {
            return [];
        }

        // 5. Check Barber Holidays
        $isHoliday = $barber->holidays()->whereDate('holiday_date', $dateString)->exists();
        if ($isHoliday) {
            return [];
        }

        // 6. Calculate intersection of Barber schedule and Shop business hours
        $startWindow = Carbon::parse($dateString . ' ' . max($businessHour->open_time, $schedule->start_time));
        $endWindow = Carbon::parse($dateString . ' ' . min($businessHour->close_time, $schedule->end_time));

        // 7. Get existing bookings for this barber on this date (exclude Cancelled)
        $existingBookings = Booking::where('barber_id', $barberId)
            ->whereDate('booking_date', $dateString)
            ->where('status', '!=', 'Cancelled')
            ->get();

        $slots = [];
        $currentSlot = $startWindow->copy();

        // 8. Generate 30-minute interval slots
        while ($currentSlot->copy()->addMinutes($duration)->lte($endWindow)) {
            $slotStart = $currentSlot->copy();
            $slotEnd = $currentSlot->copy()->addMinutes($duration);

            // A. Check if the slot is in the past (if date is today)
            if ($date->isToday() && $slotStart->isBefore(Carbon::now())) {
                $currentSlot->addMinutes(30);
                continue;
            }

            // B. Check for overlap with existing bookings
            $isOverlapping = false;
            foreach ($existingBookings as $booking) {
                $bookingStart = Carbon::parse($dateString . ' ' . $booking->booking_time);
                $bookingEnd = Carbon::parse($dateString . ' ' . $booking->end_time);

                // Overlap condition: slotStart < bookingEnd && slotEnd > bookingStart
                if ($slotStart->isBefore($bookingEnd) && $slotEnd->isAfter($bookingStart)) {
                    $isOverlapping = true;
                    break;
                }
            }

            if (!$isOverlapping) {
                $slots[] = [
                    'time' => $slotStart->format('H:i'),
                    'end_time' => $slotEnd->format('H:i'),
                    'available' => true,
                ];
            }

            $currentSlot->addMinutes(30);
        }

        return $slots;
    }
}
