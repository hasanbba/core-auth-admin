<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\RequirePrivateFrontendPreview;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * UI-01 scoped server contracts for the private design-system showcase.
 *
 * These tests deliberately avoid database access, migrations and seeders.
 * Vue component behavior is verified separately in an isolated browser.
 */
class PrivateDesignSystemShowcaseTest extends TestCase
{
    public function test_showcase_route_is_named_guarded_and_bounded(): void
    {
        $this->app->make(Kernel::class);

        $route = Route::getRoutes()->getByName('foundation.design-system');

        $this->assertNotNull($route);
        $this->assertSame('/foundation/design-system', route('foundation.design-system', absolute: false));
        $this->assertSame(['GET', 'HEAD'], $route->methods());

        $middleware = Route::gatherRouteMiddleware($route);
        $this->assertContains(RequirePrivateFrontendPreview::class, $middleware);
        $this->assertContains(HandleInertiaRequests::class, $middleware);
        $this->assertContains(StartSession::class, $middleware);
        $this->assertLessThan(
            array_search(StartSession::class, $middleware, true),
            array_search(RequirePrivateFrontendPreview::class, $middleware, true),
        );
    }

    public function test_shared_navigation_is_server_generated_and_preserves_existing_entries(): void
    {
        $shared = (new HandleInertiaRequests())->share(Request::create('/foundation'));

        $this->assertSame(
            ['Overview', 'Details', 'Design system'],
            array_column($shared['navigation'], 'label'),
        );
        $this->assertSame(
            ['/foundation', '/foundation/details', '/foundation/design-system'],
            array_column($shared['navigation'], 'href'),
        );

        foreach ($shared['navigation'] as $item) {
            $this->assertStringStartsWith('/', $item['href']);
            $this->assertStringNotContainsString('//', $item['href']);
        }
    }

    public function test_showcase_is_denied_without_private_preview_conditions(): void
    {
        config(['database.default' => 'psd-disabled']);
        $original = getenv('PSD_PRIVATE_FRONTEND_PREVIEW', true);
        putenv('PSD_PRIVATE_FRONTEND_PREVIEW=1');

        try {
            $this->app->instance('env', 'local');

            // PHPUnit runs under the CLI SAPI, never the required cli-server SAPI.
            $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
                ->get('/foundation/design-system')
                ->assertNotFound();

            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.25'])
                ->get('/foundation/design-system', [
                    'X-Forwarded-For' => '127.0.0.1',
                    'Forwarded' => 'for=127.0.0.1',
                ])
                ->assertNotFound();
        } finally {
            putenv($original === false
                ? 'PSD_PRIVATE_FRONTEND_PREVIEW'
                : 'PSD_PRIVATE_FRONTEND_PREVIEW='.$original);
        }
    }

    public function test_accepted_foundation_routes_are_preserved(): void
    {
        $this->assertNotNull(Route::getRoutes()->getByName('foundation.overview'));
        $this->assertNotNull(Route::getRoutes()->getByName('foundation.details'));
        $this->assertSame('/foundation', route('foundation.overview', absolute: false));
        $this->assertSame('/foundation/details', route('foundation.details', absolute: false));
    }
}
