<?php

namespace App\Services\Auth;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterUserService
{
    public function handle(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'type' => UserType::USER->value,
            ]);

            return [
                'user' => $user,
                'token' => $user->createToken('api_token')->plainTextToken,
            ];
        });
    }
}
