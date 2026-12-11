<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Allows the uninstalled_retained registration state (LT-10). Uninstall removes
 * the plugin files but keeps the version record, its digest and the audit history.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `plugin_versions` DROP CONSTRAINT `ck_plugin_versions_state`');
        DB::statement(<<<'SQL'
            ALTER TABLE `plugin_versions`
                ADD CONSTRAINT `ck_plugin_versions_state`
                CHECK (`registration_state` IN ('installed_inactive', 'uninstalled_retained'))
            SQL);
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `plugin_versions` DROP CONSTRAINT `ck_plugin_versions_state`');
        DB::statement(<<<'SQL'
            ALTER TABLE `plugin_versions`
                ADD CONSTRAINT `ck_plugin_versions_state`
                CHECK (`registration_state` IN ('installed_inactive'))
            SQL);
    }
};
