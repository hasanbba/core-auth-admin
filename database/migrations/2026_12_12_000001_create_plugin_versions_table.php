<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Registered plugin versions and their provenance (see docs/database/DATA_DICTIONARY.md).
 *
 * A row is created when a verified package is installed inactive. The digest
 * is the SHA-256 of the exact archive that was installed.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `plugin_versions` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `plugin_id` BIGINT UNSIGNED NOT NULL,
                `version_label` VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `package_digest` VARBINARY(64) NOT NULL,
                `registration_state` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_plugin_versions_plugin_version` (`plugin_id`, `version_label`),
                CONSTRAINT `fk_plugin_versions_plugin` FOREIGN KEY (`plugin_id`) REFERENCES `plugins` (`id`)
                    ON DELETE RESTRICT ON UPDATE RESTRICT,
                CONSTRAINT `ck_plugin_versions_state` CHECK (`registration_state` IN ('installed_inactive'))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('plugin_versions');
    }
};
