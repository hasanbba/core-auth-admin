<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PHY-03 follow-up (DEC-062): named CHECK constraint on the must-change flag,
 * microsecond precision on password reset token timestamps, and an ASCII
 * binary collation for the session identifier, which is a machine key.
 *
 * Not covered here, pending owner decision: token_hash storage type (changes
 * the hashing code and existing rows), roles.deleted_at type, and
 * sessions.last_activity width.
 *
 * Rollback restores the state recorded by migrations 000007 and earlier.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `account_passwords` ADD CONSTRAINT `ck_account_passwords_must_change` CHECK (`must_change` IN (0, 1))');

        DB::statement('ALTER TABLE `password_reset_tokens` MODIFY `expires_at` DATETIME(6) NOT NULL, MODIFY `created_at` DATETIME(6) NOT NULL');

        DB::statement('ALTER TABLE `sessions` MODIFY `id` VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `sessions` MODIFY `id` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL');

        DB::statement('ALTER TABLE `password_reset_tokens` MODIFY `expires_at` DATETIME NOT NULL, MODIFY `created_at` DATETIME NOT NULL');

        DB::statement('ALTER TABLE `account_passwords` DROP CONSTRAINT `ck_account_passwords_must_change`');
    }
};
