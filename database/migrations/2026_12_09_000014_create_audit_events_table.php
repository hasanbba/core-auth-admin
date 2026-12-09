<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `audit_events` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `actor_user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
                `actor_ref` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `subject_ref` VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `event_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `outcome` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `correlation_key` VARCHAR(160) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `occurred_at` DATETIME(6) NOT NULL,
                `context` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
                PRIMARY KEY (`id`),
                KEY `ix_audit_actor` (`actor_user_id`),
                KEY `ix_audit_subject_time` (`subject_ref`, `occurred_at`, `id`),
                KEY `ix_audit_correlation` (`correlation_key`),
                CONSTRAINT `fk_audit_events_actor_user_id` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `ck_audit_context_json` CHECK (JSON_VALID(context) AND JSON_TYPE(context) = 'OBJECT'),
                CONSTRAINT `ck_audit_outcome` CHECK (outcome IN ('success', 'denied', 'failure'))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_events');
    }
};
