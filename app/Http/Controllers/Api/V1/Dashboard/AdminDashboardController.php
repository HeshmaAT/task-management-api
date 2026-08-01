<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Resources\Dashboard\DashboardResource;
use App\Services\Dashboard\GetAdminDashboardStatisticsService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly GetAdminDashboardStatisticsService $getAdminDashboardStatisticsService
    ) {
    }

    public function __invoke(): JsonResponse
    {
        return $this->resourceResponse(
            resource: new DashboardResource(
                $this->getAdminDashboardStatisticsService->handle()
            ),
            message: 'Admin dashboard statistics retrieved successfully.'
        );
    }
}
