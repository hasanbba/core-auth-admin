<?php

namespace App\Audit;

use App\Models\AuditEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Records a refused authenticated request as authority.denied (AUDIT-DENIAL scope, approved 2026-12-15).
 *
 * Repeated refusals by the same actor on the same route within one minute are collapsed into the
 * first row, whose context count is incremented, so a repeated probe cannot fill the audit table.
 * Only route and capability names are stored; request input, headers and secrets never are.
 *
 * A failure to write the audit row must not change the refusal response, so every failure is caught
 * and logged without detail. The denial itself is never weakened by this recorder.
 */
final class DenialAuditRecorder
{
    private const EVENT = 'authority.denied';

    private const REASON = 'route_forbidden';

    private const COLLAPSE_SECONDS = 60;

    public function __construct(private readonly AuditRecorder $recorder)
    {
    }

    /**
     * Records one refused request. Guests are not recorded: they have no actor.
     */
    public function record(Request $request): void
    {
        $actor = $request->user();

        if (! $actor instanceof User) {
            return;
        }

        $route = $request->route();
        $routeName = (string) ($route?->getName() ?? 'unnamed');
        $subject = 'route:'.$routeName;
        $capability = implode(',', $this->requiredCapabilities($request));

        try {
            DB::transaction(function () use ($actor, $subject, $routeName, $capability): void {
                $since = now()->subSeconds(self::COLLAPSE_SECONDS);

                $existing = AuditEvent::query()
                    ->where('actor_user_id', $actor->getKey())
                    ->where('event_key', self::EVENT)
                    ->where('subject_ref', $subject)
                    ->where('occurred_at', '>=', $since)
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                if ($existing !== null) {
                    $context = json_decode((string) $existing->context, true, 512, JSON_THROW_ON_ERROR) ?: [];
                    $context['count'] = ((int) ($context['count'] ?? 1)) + 1;
                    $existing->update(['context' => json_encode((object) $context, JSON_THROW_ON_ERROR)]);

                    return;
                }

                $this->recorder->record(
                    $actor,
                    self::EVENT,
                    $subject,
                    'denied',
                    [
                        'reason' => self::REASON,
                        'route' => $routeName,
                        'capability' => $capability,
                        'count' => 1,
                    ],
                );
            });
        } catch (Throwable $exception) {
            // Logged without the exception message, which may contain request or database detail.
            Log::warning('Denial audit could not be recorded.', [
                'event' => self::EVENT,
                'route' => $routeName,
                'exception' => $exception::class,
            ]);
        }
    }

    /**
     * Names of the capabilities the route requires through "can:" middleware, in declaration order.
     *
     * @return list<string>
     */
    private function requiredCapabilities(Request $request): array
    {
        $route = $request->route();

        if ($route === null) {
            return [];
        }

        $capabilities = [];

        foreach ($route->gatherMiddleware() as $middleware) {
            if (! is_string($middleware) || ! Str::startsWith($middleware, 'can:')) {
                continue;
            }

            foreach (explode(',', Str::after($middleware, 'can:')) as $ability) {
                $ability = trim($ability);

                if ($ability !== '') {
                    $capabilities[] = $ability;
                }
            }
        }

        return $capabilities;
    }
}
