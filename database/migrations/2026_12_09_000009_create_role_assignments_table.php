<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `role_assignments` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `user_id` BIGINT UNSIGNED NOT NULL,
                `role_id` BIGINT UNSIGNED NOT NULL,
                `scope_id` BIGINT UNSIGNED NOT NULL,
                `status` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `changed_at` DATETIME(6) NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_ra_user_role_scope` (`user_id`, `role_id`, `scope_id`),
                KEY `ix_ra_user_status` (`user_id`, `status`),
                KEY `ix_ra_role` (`role_id`),
                KEY `ix_ra_scope` (`scope_id`),
                CONSTRAINT `fk_role_assignments_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `fk_role_assignments_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `fk_role_assignments_scope_id` FOREIGN KEY (`scope_id`) REFERENCES `resource_scopes` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `ck_ra_status` CHECK (status IN ('active', 'revoked'))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('role_assignments');
    }
};
