<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * PHY-03 follow-up (DEC-062): the must-change CHECK, microsecond token timestamps
 * and the ASCII binary session identifier.
 */
class Phy03SchemaTightenTest extends TestCase
{
    use RefreshDatabase;

    public function test_must_change_check_rejects_values_other_than_zero_or_one(): void
    {
        $this->assertSame(1, DB::selectOne(
            "SELECT COUNT(*) AS n FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'account_passwords' AND CONSTRAINT_NAME = 'ck_account_passwords_must_change' AND CONSTRAINT_TYPE = 'CHECK'",
        )->n);
    }

    public function test_must_change_is_an_unsigned_tinyint(): void
    {
        $this->assertSame('tinyint(3) unsigned', DB::selectOne(
            'SELECT COLUMN_TYPE AS t FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            ['account_passwords', 'must_change'],
        )->t);
    }

    public function test_password_reset_token_timestamps_use_microsecond_precision(): void
    {
        foreach (['expires_at', 'created_at'] as $column) {
            $this->assertSame(6, (int) DB::selectOne(
                'SELECT DATETIME_PRECISION AS p FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
                ['password_reset_tokens', $column],
            )->p);
        }
    }

    public function test_roles_deleted_at_uses_microsecond_datetime(): void
    {
        $this->assertSame('datetime', DB::selectOne(
            'SELECT DATA_TYPE AS t FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            ['roles', 'deleted_at'],
        )->t);
        $this->assertSame(6, (int) DB::selectOne(
            'SELECT DATETIME_PRECISION AS p FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            ['roles', 'deleted_at'],
        )->p);
    }

    public function test_session_activity_uses_a_64_bit_integer(): void
    {
        $this->assertSame('bigint', DB::selectOne(
            'SELECT DATA_TYPE AS t FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            ['sessions', 'last_activity'],
        )->t);
    }

    public function test_session_identifier_uses_ascii_binary_collation(): void
    {
        $this->assertSame('ascii_bin', DB::selectOne(
            'SELECT COLLATION_NAME AS c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            ['sessions', 'id'],
        )->c);
    }
}
