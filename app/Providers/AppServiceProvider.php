<?php

namespace App\Providers;

use App\Auth\PsdUserProvider;
use App\Authorization\Authorizer;
use App\Authorization\ControlMode;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Fail closed: an unsupported control mode stops the application instead of running with weaker control.
        ControlMode::assertSupported(ControlMode::configured());

        Auth::provider('psd', fn ($app, array $config) => new PsdUserProvider());

        // Every capability check ("can:core.user.read", Gate::allows(...)) goes through the Authorizer.
        Gate::before(function (?User $user, string $ability): ?bool {
            if ($user === null) {
                return null;
            }

            return app(Authorizer::class)->can($user, $ability) ? true : null;
        });
    }
}
