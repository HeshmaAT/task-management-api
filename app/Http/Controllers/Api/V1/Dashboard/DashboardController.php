<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Resources\Dashboard\DashboardResource;
use App\Services\Dashboard\GetDashboardStatisticsService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly GetDashboardStatisticsService $getDashboardStatisticsService
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $statistics = $this->getDashboardStatisticsService->handle(
            $request->user()
        );

        return $this->resourceResponse(
            resource: new DashboardResource($statistics),
            message: 'Dashboard statistics retrieved successfully.'
        );
    }
}
