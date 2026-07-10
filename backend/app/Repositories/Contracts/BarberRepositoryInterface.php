<?php

namespace App\Repositories\Contracts;

interface BarberRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllActiveWithUser();

    public function getBarberWithUser($id);
}
