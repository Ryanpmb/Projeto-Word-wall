<?php 

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService 
{
    /**
     * @param array<int, mixed> $attributes
     * @return User
     */
    public function create(array $attributes): User
    {
        return User::create($attributes);
    }
}