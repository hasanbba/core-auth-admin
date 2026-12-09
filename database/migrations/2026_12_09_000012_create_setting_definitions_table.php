<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `setting_definitions` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `setting_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `value_kind` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `rules` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
                `owner_plugin_id` BIGINT UNSIGNED NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_sd_key` (`setting_key`),
                KEY `ix_sd_plugin` (`owner_plugin_id`),
                CONSTRAINT `fk_setting_definitions_owner_plugin_id` FOREIGN KEY (`owner_plugin_id`) REFERENCES `plugins` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `ck_sd_rules_json` CHECK (JSON_VALID(rules) AND JSON_TYPE(rules) = 'OBJECT')
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('setting_definitions');
    }
};
