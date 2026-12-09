<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `plugins` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `plugin_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `technical_state` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `applicability` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_plugins_key` (`plugin_key`)
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('plugins');
    }
};
