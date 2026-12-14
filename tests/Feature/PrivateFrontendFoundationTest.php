<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\RequirePrivateFrontendPreview;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PrivateFrontendFoundationTest extends TestCase
{
    public function test_fixture_routes_are_named_and_guarded_before_starting_a_session(): void
    {
        $this->app->make(Kernel::class);

        foreach (['overview' => '/foundation', 'details' => '/foundation/details'] as $page => $path) {
            $name = 'foundation.'.$page;
            $route = Route::getRoutes()->getByName($name);

            $this->assertSame($path, route($name, absolute: false));
            $this->assertSame(['GET', 'HEAD'], $route->methods());
            $middleware = Route::gatherRouteMiddleware($route);
            $this->assertContains(RequirePrivateFrontendPreview::class, $middleware);
            $this->assertContains(HandleInertiaRequests::class, $middleware);
            $this->assertContains(StartSession::class, $middleware);
            $this->assertTrue(
                collect($middleware)->contains(fn (string $m): bool => str_starts_with($m, Authenticate::class)),
                'Foundation routes must require authentication.',
            );
            $this->assertTrue(
                collect($middleware)->contains(fn (string $m): bool => str_contains($m, 'core.role.define')),
                'Foundation routes must require the core.role.define capability.',
            );
            $this->assertLessThan(
                array_search(StartSession::class, $middleware, true),
                array_search(RequirePrivateFrontendPreview::class, $middleware, true),
            );
        }
    }

    public function test_cli_and_forwarded_loopback_requests_are_denied(): void
    {
        config(['database.default' => 'psd-disabled']);
        $original = getenv('PSD_PRIVATE_FRONTEND_PREVIEW', true);
        putenv('PSD_PRIVATE_FRONTEND_PREVIEW=1');

        try {
            $this->app->instance('env', 'local');
            $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
                ->get('/foundation')
                ->assertNotFound();

            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.25'])
                ->get('/foundation/details', [
                    'X-Inertia' => 'true',
                    'X-Forwarded-For' => '127.0.0.1',
                    'Forwarded' => 'for=127.0.0.1',
                ])
                ->assertNotFound();

            $this->app->instance('env', 'production');
            $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
                ->get('/foundation/details')
                ->assertNotFound();
        } finally {
            putenv($original === false
                ? 'PSD_PRIVATE_FRONTEND_PREVIEW'
                : 'PSD_PRIVATE_FRONTEND_PREVIEW='.$original);
        }
    }

    public function test_welcome_and_health_remain_available_without_a_database(): void
    {
        config(['database.default' => 'psd-disabled']);

        $this->get('/')->assertOk()->assertViewIs('welcome');
        $this->get('/up')->assertOk();
    }
}
