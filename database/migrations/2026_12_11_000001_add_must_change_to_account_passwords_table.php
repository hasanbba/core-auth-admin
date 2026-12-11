<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Marks passwords that the user must change on next sign-in
     * (set when an administrator creates or resets the account).
     */
    public function up(): void
    {
        Schema::table('account_passwords', function (Blueprint $table): void {
            $table->boolean('must_change')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('account_passwords', function (Blueprint $table): void {
            $table->dropColumn('must_change');
        });
    }
};
