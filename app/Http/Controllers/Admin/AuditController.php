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
    public function index(Request $request): Response
    {
        $event = trim((string) $request->query('event', ''));

        $query = AuditEvent::query()->orderByDesc('id');

        if ($event !== '') {
            $query->where('event_key', $event);
        }

        $page = $query->paginate(25)->withQueryString();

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
            'filter' => ['event' => $event],
            'eventKeys' => AuditEvent::query()->distinct()->orderBy('event_key')->pluck('event_key'),
            'prevUrl' => $page->previousPageUrl(),
            'nextUrl' => $page->nextPageUrl(),
        ]);
    }
}
