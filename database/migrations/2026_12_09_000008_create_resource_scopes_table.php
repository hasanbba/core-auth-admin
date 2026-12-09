<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `resource_scopes` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `provider_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `scope_type` VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `target_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `status` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_scope_address` (`provider_key`, `scope_type`, `target_key`),
                CONSTRAINT `ck_scope_status` CHECK (status IN ('active', 'disabled'))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_scopes');
    }
};
