<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `setting_values` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `definition_id` BIGINT UNSIGNED NOT NULL,
                `context_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `value` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
                `changed_at` DATETIME(6) NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_sv_definition_context` (`definition_id`, `context_key`),
                CONSTRAINT `fk_setting_values_definition_id` FOREIGN KEY (`definition_id`) REFERENCES `setting_definitions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `ck_sv_value_json` CHECK (JSON_VALID(value))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('setting_values');
    }
};
