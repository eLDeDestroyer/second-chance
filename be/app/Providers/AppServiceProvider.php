<?php

namespace App\Providers;

use App\Http\Repositories\AuthRepository;
use App\Http\Repositories\AuthRepositoryInterface;
use App\Http\Repositories\TodoRepository;
use App\Http\Repositories\TodoRepositoryInterface;
use App\Http\Services\AuthService;
use App\Http\Services\AuthServiceInterface;
use App\Http\Services\TodoService;
use App\Http\Services\TodoServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            AuthRepositoryInterface::class,
            AuthRepository::class,
        );

        $this->app->bind(
            TodoRepositoryInterface::class,
            TodoRepository::class,
        );

        $this->app->bind(
            AuthServiceInterface::class,
            AuthService::class,
        );

        $this->app->bind(
            TodoServiceInterface::class,
            TodoService::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
