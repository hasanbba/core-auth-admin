<?php

namespace Database\Factories;

use App\Models\AccountIdentifier;
use App\Models\AccountPassword;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * Creates a user with an active username, email and password, as the
     * application expects. Use for tests and local data only.
     */
    public function definition(): array
    {
        return [
            'display_name' => fake()->name(),
            'status' => User::STATUS_ACTIVE,
        ];
    }

    /**
     * Attach a username, email and password, with the password given (default 'password').
     */
    public function withCredentials(?string $username = null, string $password = 'password'): static
    {
        return $this->afterCreating(function (User $user) use ($username, $password): void {
            $username ??= Str::lower(Str::random(10));
            $email = $username.'@example.test';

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
    }
}
