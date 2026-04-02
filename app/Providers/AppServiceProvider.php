<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            \App\Repositories\UserRepositoryInterface::class,
            \App\Repositories\UserRepository::class
        );

        \Illuminate\Support\Facades\Blade::anonymousComponentPath(resource_path('views/livewire/components'));
    }

    public function boot(): void
    {
    }
}
