<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `account_identifiers` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `user_id` BIGINT UNSIGNED NOT NULL,
                `kind` VARCHAR(12) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `display_value` VARCHAR(254) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
                `canonical_value` VARBINARY(512) NOT NULL,
                `reserved_value` VARBINARY(512) NULL DEFAULT NULL,
                `status` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `released_at` DATETIME(6) NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_ai_claim` (`kind`, `reserved_value`),
                KEY `ix_ai_user_status` (`user_id`, `status`),
                CONSTRAINT `fk_account_identifiers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `ck_ai_claim_bytes` CHECK (reserved_value IS NULL OR reserved_value = canonical_value),
                CONSTRAINT `ck_ai_claim_release` CHECK ((status = 'released' AND reserved_value IS NULL AND released_at IS NOT NULL) OR (status IN ('pending', 'active', 'retired') AND reserved_value IS NOT NULL AND released_at IS NULL)),
                CONSTRAINT `ck_ai_kind` CHECK (kind IN ('username', 'email')),
                CONSTRAINT `ck_ai_nonempty` CHECK (OCTET_LENGTH(canonical_value) > 0)
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('account_identifiers');
    }
};
