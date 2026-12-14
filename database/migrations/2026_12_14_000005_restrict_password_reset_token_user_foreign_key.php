<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Changes the password_reset_tokens to users foreign key from ON DELETE CASCADE to
 * ON DELETE RESTRICT, as the approved physical schema requires for every foreign key
 * (CORE_PHYSICAL_SCHEMA_PROPOSAL, DEC-062). A user with reset tokens cannot be deleted
 * silently; tokens are removed explicitly first.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `password_reset_tokens` DROP FOREIGN KEY `fk_password_reset_tokens_user`');
        DB::statement(<<<'SQL'
            ALTER TABLE `password_reset_tokens`
                ADD CONSTRAINT `fk_password_reset_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
                    ON DELETE RESTRICT ON UPDATE RESTRICT
            SQL);
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `password_reset_tokens` DROP FOREIGN KEY `fk_password_reset_tokens_user`');
        DB::statement(<<<'SQL'
            ALTER TABLE `password_reset_tokens`
                ADD CONSTRAINT `fk_password_reset_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
                    ON DELETE CASCADE ON UPDATE RESTRICT
            SQL);
    }
};