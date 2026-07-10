<?php

namespace App\Repositories\Eloquent;

use App\Models\Booking;
use App\Repositories\Contracts\BookingRepositoryInterface;

class BookingRepository extends BaseRepository implements BookingRepositoryInterface
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }

    public function getBookingsByCustomer(int $customerId)
    {
        return $this->model->with(['barber.user', 'service'])
            ->where('customer_id', $customerId)
            ->orderBy('booking_date', 'desc')
            ->orderBy('booking_time', 'desc')
            ->get();
    }

    public function getBookingsByBarber(int $barberId)
    {
        return $this->model->with(['customer', 'service'])
            ->where('barber_id', $barberId)
            ->orderBy('booking_date', 'desc')
            ->orderBy('booking_time', 'desc')
            ->get();
    }

    public function getBookingWithDetails($id)
    {
        return $this->model->with(['barber.user', 'service', 'customer'])
            ->findOrFail($id);
    }
}
