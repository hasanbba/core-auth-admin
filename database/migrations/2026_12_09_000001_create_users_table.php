<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `users` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `display_name` VARCHAR(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
                `status` VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `created_at` DATETIME(6) NOT NULL,
                PRIMARY KEY (`id`),
                CONSTRAINT `ck_users_status` CHECK (status IN ('pending', 'active', 'disabled', 'suspended', 'deactivated'))
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
