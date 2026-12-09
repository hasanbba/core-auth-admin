<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE `account_passwords` (
                `user_id` BIGINT UNSIGNED NOT NULL,
                `password_hash` VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `changed_at` DATETIME(6) NOT NULL,
                PRIMARY KEY (`user_id`),
                CONSTRAINT `fk_account_passwords_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
            ) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('account_passwords');
    }
};
