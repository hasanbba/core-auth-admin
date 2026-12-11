<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the administrative intent dimension to the plugin registry.
 *
 * Intent records what an administrator asked for. It is not activation:
 * nothing runs or loads because of this column. Lifecycle activation (LT-03)
 * will be governed separately.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE `plugins`
                ADD COLUMN `administrative_intent` VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin
                    NOT NULL DEFAULT 'disabled',
                ADD CONSTRAINT `ck_plugins_administrative_intent`
                    CHECK (`administrative_intent` IN ('enabled', 'disabled'))
            SQL);
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `plugins` DROP CONSTRAINT `ck_plugins_administrative_intent`');
        DB::statement('ALTER TABLE `plugins` DROP COLUMN `administrative_intent`');
    }
};
