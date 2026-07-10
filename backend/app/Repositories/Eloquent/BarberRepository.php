<?php

namespace App\Repositories\Eloquent;

use App\Models\Barber;
use App\Repositories\Contracts\BarberRepositoryInterface;

class BarberRepository extends BaseRepository implements BarberRepositoryInterface
{
    public function __construct(Barber $model)
    {
        parent::__construct($model);
    }

    public function getAllActiveWithUser()
    {
        return $this->model->with('user')
            ->where('status', 'active')
            ->get();
    }

    public function getBarberWithUser($id)
    {
        return $this->model->with(['user', 'workingSchedules', 'holidays'])
            ->findOrFail($id);
    }
}
