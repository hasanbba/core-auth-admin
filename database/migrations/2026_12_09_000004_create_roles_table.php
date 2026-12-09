<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `roles` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `role_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `status` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `protected_flag` TINYINT UNSIGNED NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_roles_key` (`role_key`),
                CONSTRAINT `ck_roles_protected` CHECK (protected_flag IN (0, 1)),
                CONSTRAINT `ck_roles_status` CHECK (status IN ('active', 'disabled'))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
