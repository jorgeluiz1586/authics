<?php

use App\Services\RegistrationService;
use App\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

uses(TestCase::class);

it('registers and logs in a user', function () {
    $userData = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
    ];

    $userMock = Mockery::mock(User::class);

    $userRepository = Mockery::mock(UserRepositoryInterface::class);
    $userRepository->shouldReceive('create')
        ->once()
        ->with($userData)
        ->andReturn($userMock);

    Auth::shouldReceive('login')
        ->once()
        ->with($userMock);

    $service = new RegistrationService($userRepository);
    $result = $service->registerUser($userData);

    expect($result)->toBe($userMock);
});
