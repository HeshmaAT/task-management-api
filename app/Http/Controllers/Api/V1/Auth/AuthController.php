<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\LoginUserService;
use App\Services\Auth\LogoutUserService;
use App\Services\Auth\RegisterUserService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly RegisterUserService $registerUserService,
        private readonly LoginUserService $loginUserService,
        private readonly LogoutUserService $logoutUserService
    ) {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->registerUserService->handle($request->validated());

        return $this->successResponse(
            data: [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ],
            message: 'Registered successfully.',
            statusCode: Response::HTTP_CREATED
        );
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->loginUserService->handle($request->validated());

        return $this->successResponse(
            data: [
                'user' => new UserResource($result['user']),
                'token_type' => 'Bearer',
                'token' => $result['token'],
            ],
            message: 'Logged in successfully.'
        );
    }

    public function logout(Request $request): JsonResponse
    {
        $this->logoutUserService->handle($request->user());

        return $this->successResponse(
            message: 'Logged out successfully.'
        );
    }

    public function me(Request $request): JsonResponse
    {
        return $this->resourceResponse(
            resource: new UserResource($request->user()),
            message: 'Authenticated user retrieved successfully.'
        );
    }
}
