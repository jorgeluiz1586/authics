<?php

namespace App\Services;

use App\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegistrationService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function registerUser(array $validatedData): User
    {
        $user = $this->userRepository->create($validatedData);
        
        Auth::login($user);
        
        return $user;
    }
}
