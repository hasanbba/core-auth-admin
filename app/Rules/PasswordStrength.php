<?php

namespace App\Rules;

use App\Auth\PasswordPolicy;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Enforces the minimum length and the common-password check for one password field.
 */
class PasswordStrength implements ValidationRule
{
    public function __construct(private readonly int $minimum)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        $problem = PasswordPolicy::problemWith($value, $this->minimum);

        if ($problem !== null) {
            $fail($problem);
        }
    }
}
