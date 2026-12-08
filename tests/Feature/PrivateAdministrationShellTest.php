<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Http\Request;
use Tests\TestCase;

class PrivateAdministrationShellTest extends TestCase
{
    public function test_core_preview_navigation_remains_presentation_metadata(): void
    {
        $this->app['config']->set('database.default', 'psd-disabled');

        $shared = (new HandleInertiaRequests())->share(Request::create('/foundation'));

        $this->assertSame([
            ['label' => 'Overview', 'href' => '/foundation'],
            ['label' => 'Details', 'href' => '/foundation/details'],
            ['label' => 'Design system', 'href' => '/foundation/design-system'],
        ], $shared['navigation']);
        foreach (['auth', 'user', 'permissions', 'roles'] as $key) {
            $this->assertArrayNotHasKey($key, $shared);
        }
    }
}
