<?php

namespace App\Repositories\Contracts;

interface BookingRepositoryInterface extends BaseRepositoryInterface
{
    public function getBookingsByCustomer(int $customerId);

    public function getBookingsByBarber(int $barberId);

    public function getBookingWithDetails($id);
}
