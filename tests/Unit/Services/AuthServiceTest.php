<?php

use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class);

it('authenticates a user successfully', function () {
    Auth::shouldReceive('attempt')
        ->once()
        ->with(['email' => 'test@example.com', 'password' => 'password'], false)
        ->andReturn(true);

    $service = new AuthService();
    $service->authenticate('test@example.com', 'password');
    
    expect(true)->toBeTrue();
});

it('throws validation exception on failed authentication', function () {
    Auth::shouldReceive('attempt')
        ->once()
        ->with(['email' => 'wrong@example.com', 'password' => 'password'], false)
        ->andReturn(false);

    $service = new AuthService();
    
    expect(fn() => $service->authenticate('wrong@example.com', 'password'))
        ->toThrow(ValidationException::class);
});

it('logs out a user successfully', function () {
    $guard = Mockery::mock();
    $guard->shouldReceive('logout')->once();
    
    Auth::shouldReceive('guard')
        ->with('web')
        ->andReturn($guard);

    $service = new AuthService();
    $service->logout();
    
    expect(true)->toBeTrue();
});
