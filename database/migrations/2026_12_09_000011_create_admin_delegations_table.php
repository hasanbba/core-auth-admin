<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `admin_delegations` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `actor_user_id` BIGINT UNSIGNED NOT NULL,
                `permission_id` BIGINT UNSIGNED NOT NULL,
                `scope_id` BIGINT UNSIGNED NOT NULL,
                `status` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_ad_actor_permission_scope` (`actor_user_id`, `permission_id`, `scope_id`),
                KEY `ix_ad_permission` (`permission_id`),
                KEY `ix_ad_scope` (`scope_id`),
                CONSTRAINT `fk_admin_delegations_actor_user_id` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `fk_admin_delegations_permission_id` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `fk_admin_delegations_scope_id` FOREIGN KEY (`scope_id`) REFERENCES `resource_scopes` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
                CONSTRAINT `ck_ad_status` CHECK (status IN ('active', 'revoked'))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_delegations');
    }
};
