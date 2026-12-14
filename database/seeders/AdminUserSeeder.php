<?php

namespace Database\Seeders;

use App\Models\AccountIdentifier;
use App\Models\AccountPassword;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Creates the first Super Admin. The password is read from the environment
 * (PSD_ADMIN_PASSWORD) and never stored in code. Re-running is a no-op when
 * the username already exists.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('PSD_ADMIN_USERNAME', 'admin');
        $email = env('PSD_ADMIN_EMAIL', 'admin@example.com');
        $password = env('PSD_ADMIN_PASSWORD');

        if (! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException('Set PSD_ADMIN_PASSWORD (at least 12 characters) in .env before seeding.');
        }

        $exists = AccountIdentifier::query()
            ->where('kind', AccountIdentifier::KIND_USERNAME)
            ->where('reserved_value', AccountIdentifier::canonicalize($username))
            ->exists();

        if ($exists) {
            $this->command?->info('Admin account already exists; skipping.');

            return;
        }

        DB::transaction(function () use ($username, $email, $password): void {
            $user = User::query()->create([
                'display_name' => 'Super Admin',
                'status' => User::STATUS_ACTIVE,
            ]);

            foreach ([
                [AccountIdentifier::KIND_USERNAME, $username],
                [AccountIdentifier::KIND_EMAIL, $email],
            ] as [$kind, $value]) {
                $canonical = AccountIdentifier::canonicalize($value);

                AccountIdentifier::query()->create([
                    'user_id' => $user->id,
                    'kind' => $kind,
                    'display_value' => $value,
                    'canonical_value' => $canonical,
                    'reserved_value' => $canonical,
                    'status' => AccountIdentifier::STATUS_ACTIVE,
                ]);
            }

            AccountPassword::query()->create([
                'user_id' => $user->id,
                'password_hash' => Hash::make($password),
                'changed_at' => now(),
                'must_change' => false,
            ]);
        });

        $this->command?->info("Admin account '{$username}' created.");
    }
}
