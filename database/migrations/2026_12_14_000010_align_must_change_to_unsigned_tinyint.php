<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PHY-03 follow-up (DEC-062): align account_passwords.must_change with the
 * physical schema convention (TINYINT UNSIGNED with a 0/1 CHECK) instead of the
 * signed TINYINT(1) created by Laravel's boolean() helper. The named CHECK from
 * migration 000008 is kept. Values are only 0 or 1, so no data changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `account_passwords` MODIFY `must_change` TINYINT UNSIGNED NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `account_passwords` MODIFY `must_change` TINYINT(1) NOT NULL');
    }
};
