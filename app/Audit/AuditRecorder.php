<?php

namespace App\Audit;

use App\Models\AuditEvent;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Writes an immutable record of a security-relevant action.
 *
 * Every event and context key must be on the allow-list in AuditContextPolicy. A rejected
 * call throws before anything is written, so the caller's transaction or request fails
 * instead of storing an unreviewed or secret value.
 */
class AuditRecorder
{
    /**
     * @param  array<string, mixed>  $context
     *
     * @throws \InvalidArgumentException when the event or a context key is not allowed
     */
    public function record(
        ?User $actor,
        string $eventKey,
        string $subjectRef,
        string $outcome = 'success',
        array $context = [],
        ?string $correlationKey = null,
    ): void {
        AuditContextPolicy::assertAllowed($eventKey, $context);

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
