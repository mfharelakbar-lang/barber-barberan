<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Services\ServiceService;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    protected ServiceService $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    /**
     * GET /services
     * Retrieve all available services.
     */
    public function index(): JsonResponse
    {
        $services = $this->serviceService->getAllServices();

        return response()->json([
            'services' => ServiceResource::collection($services),
        ], 200);
    }
}
