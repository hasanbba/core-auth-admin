<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `permissions` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `capability_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `plugin_id` BIGINT UNSIGNED NULL DEFAULT NULL,
                `protected_flag` TINYINT UNSIGNED NOT NULL,
                `status` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_permissions_key` (`capability_key`),
                KEY `ix_permissions_plugin` (`plugin_id`),
                CONSTRAINT `fk_permissions_plugin_id` FOREIGN KEY (`plugin_id`) REFERENCES `plugins` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `ck_permissions_protected` CHECK (protected_flag IN (0, 1) AND (protected_flag = 0 OR plugin_id IS NULL)),
                CONSTRAINT `ck_permissions_status` CHECK (status IN ('active', 'disabled'))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
