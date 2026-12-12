<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the soft-delete marker used by the roles Trash.
 *
 * A trashed role (deleted_at set) grants nothing: the Authorizer and the password
 * policy filter it out, and Eloquent excludes it from ordinary queries. The
 * status CHECK constraint is unchanged, so trashing never alters the active or
 * disabled state, and restoring returns the role to the state it had.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            $table->dropSoftDeletes();
        });
    }
};
