<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountIdentifier;
use App\Models\AuditEvent;
use App\Settings\SettingsRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditController extends Controller
{
    /** Page sizes offered in the UI; any other requested value falls back to the default. */
    private const PER_PAGE_OPTIONS = [5, 10, 25, 50];

    private const DEFAULT_PER_PAGE = 10;

    public function index(Request $request): Response
    {
        $event = trim((string) $request->query('event', ''));

        $perPage = (int) $request->query('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : self::DEFAULT_PER_PAGE;

        $query = AuditEvent::query()->orderByDesc('id');

        if ($event !== '') {
            $query->where('event_key', $event);
        }

        $page = $query->paginate($perPage)->withQueryString();

        $actorIds = collect($page->items())->pluck('actor_user_id')->filter()->unique()->values();

        $usernames = AccountIdentifier::query()
            ->where('kind', AccountIdentifier::KIND_USERNAME)
            ->where('status', AccountIdentifier::STATUS_ACTIVE)
            ->whereIn('user_id', $actorIds)
            ->pluck('display_value', 'user_id');

        $events = collect($page->items())->map(fn (AuditEvent $e) => [
            'id' => $e->id,
            'occurred_at' => app(SettingsRepository::class)->formatDateTime($e->occurred_at),
            'actor' => $e->actor_user_id ? ($usernames[$e->actor_user_id] ?? $e->actor_ref) : 'system',
            'event_key' => $e->event_key,
            'subject_ref' => $e->subject_ref,
            'outcome' => $e->outcome,
            'context' => $e->context,
        ])->values();

        return Inertia::render('Admin/Audit/Index', [
            'title' => 'Audit log',
            'events' => $events,
            'stats' => $this->outcomeStats(),
            'filter' => ['event' => $event, 'per_page' => $perPage],
            'eventKeys' => AuditEvent::query()->distinct()->orderBy('event_key')->pluck('event_key'),
            'pagination' => [
                'current' => $page->currentPage(),
                'last' => $page->lastPage(),
                'total' => $page->total(),
                'from' => $page->firstItem() ?? 0,
                'to' => $page->lastItem() ?? 0,
            ],
        ]);
    }

    /**
     * Totals across the whole log, independent of the event filter.
     *
     * One grouped query keeps the cards cheap even on a large log.
     *
     * @return array{total: int, success: int, denied: int, failure: int}
     */
    private function outcomeStats(): array
    {
        $counts = AuditEvent::query()
            ->selectRaw('outcome, COUNT(*) as aggregate')
            ->groupBy('outcome')
            ->pluck('aggregate', 'outcome');

        return [
            'total' => (int) $counts->sum(),
            'success' => (int) ($counts['success'] ?? 0),
            'denied' => (int) ($counts['denied'] ?? 0),
            'failure' => (int) ($counts['failure'] ?? 0),
        ];
    }
}
