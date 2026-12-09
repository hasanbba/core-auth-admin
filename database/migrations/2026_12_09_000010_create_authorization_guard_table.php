<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `authorization_guard` (
                `id` BIGINT UNSIGNED NOT NULL,
                `revision` BIGINT UNSIGNED NOT NULL,
                PRIMARY KEY (`id`),
                CONSTRAINT `ck_auth_guard_singleton` CHECK (id = 1),
                CONSTRAINT `ck_auth_guard_revision` CHECK (revision >= 1)
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('authorization_guard');
    }
};
