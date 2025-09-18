<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;

class AutenticateService
{
    public function autenticate(string $email, string $password): array
    {
        $user = User::query()->where('email', $email)->first();
        if(!Hash::check($password, $user->password)) {
            throw new Exception('email or password incorret', 403);
        }

        $token = $user->createToken('access_token')->plainTextToken;

        return [
            'user' => $user,
            'access_token' => $token
        ];
    }
}