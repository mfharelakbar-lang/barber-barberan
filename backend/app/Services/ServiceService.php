<?php

namespace App\Services;

use App\Repositories\Contracts\ServiceRepositoryInterface;

class ServiceService
{
    protected ServiceRepositoryInterface $serviceRepository;

    public function __construct(ServiceRepositoryInterface $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    /**
     * Get all services.
     */
    public function getAllServices()
    {
        return $this->serviceRepository->all();
    }
}
