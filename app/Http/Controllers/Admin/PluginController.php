<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Plugins\PluginDiscovery;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Lists plugin manifests found on disk. Read-only: nothing is installed,
 * activated or executed from this page.
 */
class PluginController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Plugins/Index', [
            'title' => 'Plugins',
            'plugins' => (new PluginDiscovery(base_path('plugins')))->discover(),
        ]);
    }
}
