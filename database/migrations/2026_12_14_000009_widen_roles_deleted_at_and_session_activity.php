<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PHY-03 follow-up (DEC-062): microsecond precision for the roles Trash marker
 * and a 64-bit activity timestamp for sessions, which removes the 2038 limit of
 * INT. The Laravel session driver stores the activity time as a Unix timestamp,
 * so no application code changes.
 *
 * The roles.deleted_at conversion from TIMESTAMP to DATETIME(6) reads the stored
 * value in the connection time zone; run and verify it under the same time zone
 * as the application.
 *
 * token_hash remains CHAR(64) hexadecimal by owner decision (DEC-062).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `roles` MODIFY `deleted_at` DATETIME(6) NULL');

        DB::statement('ALTER TABLE `sessions` MODIFY `last_activity` BIGINT NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `sessions` MODIFY `last_activity` INT NOT NULL');

        DB::statement('ALTER TABLE `roles` MODIFY `deleted_at` TIMESTAMP NULL');
    }
};
