<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Schema details from the approved physical schema (DEC-062): no column defaults on
 * must_change and administrative_intent, and utf8mb4_bin on sessions.
 */
class SchemaDefaultsAndCollationTest extends TestCase
{
    use RefreshDatabase;

    public function test_must_change_and_administrative_intent_have_no_column_default(): void
    {
        $this->assertNull($this->column('account_passwords', 'must_change')->COLUMN_DEFAULT);
        $this->assertNull($this->column('plugins', 'administrative_intent')->COLUMN_DEFAULT);
    }

    public function test_sessions_uses_utf8mb4_bin(): void
    {
        $this->assertSame('utf8mb4_bin', DB::selectOne(
            'SELECT TABLE_COLLATION AS collation FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            ['sessions'],
        )->collation);
    }

    private function column(string $table, string $column): object
    {
        return DB::selectOne(
            'SELECT COLUMN_DEFAULT FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            [$table, $column],
        );
    }
}