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

        // Guests must not see the preview pages; they are listed only for core.role.define holders.
        $this->assertSame([], $shared['navigation']);
        foreach (['auth', 'user', 'permissions', 'roles'] as $key) {
            $this->assertArrayNotHasKey($key, $shared);
        }
    }
}
