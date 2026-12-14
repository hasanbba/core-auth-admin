<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Inserts the fixed installation-wide authorization guard row (DEC-029, PHY-04): id 1, revision 1.
 * insertOrIgnore keeps the migration safe to re-run where the row already exists.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('authorization_guard')->insertOrIgnore([
            ['id' => 1, 'revision' => 1],
        ]);
    }

    public function down(): void
    {
        // The guard row is part of the fixed schema. Removing it would disable serialization,
        // so the rollback leaves it in place.
    }
};