<?php

namespace App\Audit;

use App\Models\AuditEvent;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Writes an immutable record of a security-relevant action.
 * Context is stored as a JSON object and must never contain passwords or hashes.
 */
class AuditRecorder
{
    /**
     * @param  array<string, scalar|null>  $context
     */
    public function record(
        ?User $actor,
        string $eventKey,
        string $subjectRef,
        string $outcome = 'success',
        array $context = [],
        ?string $correlationKey = null,
    ): void {
        AuditEvent::query()->create([
            'actor_user_id' => $actor?->getKey(),
            'actor_ref' => $actor ? 'user:'.$actor->getKey() : 'system',
            'subject_ref' => $subjectRef,
            'event_key' => $eventKey,
            'outcome' => $outcome,
            'correlation_key' => $correlationKey ?? (string) Str::uuid(),
            'occurred_at' => now(),
            'context' => json_encode((object) $context, JSON_THROW_ON_ERROR),
        ]);
    }
}
