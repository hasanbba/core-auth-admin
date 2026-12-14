<?php

namespace Tests\Feature;

use App\Models\AccountIdentifier;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * CORE-01 validation (proposal in docs/roadmap/CORE_01_SCOPE.md): deactivating an account
 * keeps its identifier claim, so the same username cannot be claimed again.
 */
class CoreIdentityLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_deactivated_account_keeps_its_username_claim(): void
    {
        $user = User::factory()->create();
        DB::table('account_identifiers')->insert([
            'user_id' => $user->id,
            'kind' => AccountIdentifier::KIND_USERNAME,
            'display_value' => 'Alice_01',
            'canonical_value' => 'alice_01',
            'reserved_value' => 'alice_01',
            'status' => AccountIdentifier::STATUS_ACTIVE,
        ]);

        $user->update(['status' => User::STATUS_DEACTIVATED]);

        $this->assertSame(AccountIdentifier::STATUS_ACTIVE, DB::table('account_identifiers')
            ->where('user_id', $user->id)
            ->value('status'));
    }

    public function test_a_retained_username_cannot_be_claimed_again_by_another_account(): void
    {
        $first = User::factory()->create();
        DB::table('account_identifiers')->insert([
            'user_id' => $first->id,
            'kind' => AccountIdentifier::KIND_USERNAME,
            'display_value' => 'Alice_01',
            'canonical_value' => 'alice_01',
            'reserved_value' => 'alice_01',
            'status' => AccountIdentifier::STATUS_ACTIVE,
        ]);
        $first->update(['status' => User::STATUS_DEACTIVATED]);
        $second = User::factory()->create();

        $this->expectException(QueryException::class);

        DB::table('account_identifiers')->insert([
            'user_id' => $second->id,
            'kind' => AccountIdentifier::KIND_USERNAME,
            'display_value' => 'alice_01',
            'canonical_value' => 'alice_01',
            'reserved_value' => 'alice_01',
            'status' => AccountIdentifier::STATUS_ACTIVE,
        ]);
    }
}
