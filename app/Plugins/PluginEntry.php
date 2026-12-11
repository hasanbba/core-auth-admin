<?php

namespace App\Plugins;

/**
 * Contract for a plugin's backend entry class (manifest field backend_entry).
 *
 * Core resolves the class only for an active plugin, after the installed files
 * pass verification. The class runs in the same PHP process as Core, so this is
 * not a sandbox: only trusted, signed packages may be activated.
 */
interface PluginEntry
{
    /**
     * Handles one request addressed to the plugin. Must not change Core data.
     *
     * @return array<string, mixed>
     */
    public function handle(): array;
}
