<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the sessions to users foreign key with ON DELETE RESTRICT and ON UPDATE RESTRICT, as the
 * approved physical schema requires for every foreign key (DEC-062). Session rows with a NULL
 * user_id (guests) are allowed. Existing rows must reference existing users; the migration fails
 * otherwise rather than deleting session data.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE `sessions`
                ADD CONSTRAINT `fk_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
                    ON DELETE RESTRICT ON UPDATE RESTRICT
            SQL);
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `sessions` DROP FOREIGN KEY `fk_sessions_user`');
    }
};