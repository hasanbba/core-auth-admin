<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Brings three schema details in line with the approved physical schema (DEC-062):
 * - the approved proposal sets no column defaults, so the DEFAULT values on
 *   account_passwords.must_change and plugins.administrative_intent are removed. Every
 *   insert must now set these columns explicitly (UserFactory, AdminUserSeeder and
 *   PluginInstaller already do);
 * - sessions uses utf8mb4_bin, as the approved schema requires for text identifiers.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `account_passwords` ALTER COLUMN `must_change` DROP DEFAULT');
        DB::statement("ALTER TABLE `plugins` ALTER COLUMN `administrative_intent` DROP DEFAULT");
        DB::statement('ALTER TABLE `sessions` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_bin');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `account_passwords` ALTER COLUMN `must_change` SET DEFAULT 0');
        DB::statement("ALTER TABLE `plugins` ALTER COLUMN `administrative_intent` SET DEFAULT 'disabled'");
        DB::statement('ALTER TABLE `sessions` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }
};