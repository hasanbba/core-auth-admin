<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds an administrator-chosen display name to the plugin registry.
 *
 * The name is presentation only. It does not change the manifest, the installed
 * files or the signed package. Null means "use the name from the manifest".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plugins', function (Blueprint $table): void {
            $table->string('display_name', 120)->nullable()->after('plugin_key');
        });
    }

    public function down(): void
    {
        Schema::table('plugins', function (Blueprint $table): void {
            $table->dropColumn('display_name');
        });
    }
};
