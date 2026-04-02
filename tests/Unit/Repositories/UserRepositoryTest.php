<?php

use App\Repositories\UserRepository;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('creates a user and hashes the password', function () {
    Event::fake();
    
    $repository = new UserRepository();
    
    $userData = [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'secret123',
    ];
    
    $user = $repository->create($userData);
    
    expect($user)->toBeInstanceOf(User::class);
    expect($user->name)->toBe('John Doe');
    expect($user->email)->toBe('john@example.com');
    expect(Hash::check('secret123', $user->password))->toBeTrue();
    
    Event::assertDispatched(Registered::class, function ($e) use ($user) {
        return $e->user->id === $user->id;
    });
});

it('finds a user by email', function () {
    $user = User::factory()->create([
        'email' => 'findme@example.com'
    ]);
    
    $repository = new UserRepository();
    $foundUser = $repository->findByEmail('findme@example.com');
    
    expect($foundUser)->not->toBeNull();
    expect($foundUser->id)->toBe($user->id);
    
    $notFound = $repository->findByEmail('doesnotexist@example.com');
    expect($notFound)->toBeNull();
});
