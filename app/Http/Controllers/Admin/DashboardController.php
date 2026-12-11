<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountIdentifier;
use App\Models\AccountPassword;
use App\Models\AuditEvent;
use App\Models\User;
use App\Settings\SettingsRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $counts = User::query()
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw("SUM(status = 'active') AS active")
            ->selectRaw("SUM(status = 'disabled') AS disabled")
            ->selectRaw('(SELECT COUNT(*) FROM account_passwords WHERE must_change = 1) AS must_change')
            ->first();

        $canViewAudit = $user->can('audit.view');

        $recent = [];

        if ($canViewAudit) {
            $events = AuditEvent::query()->orderByDesc('id')->limit(6)->get();

            $usernames = AccountIdentifier::query()
                ->where('kind', AccountIdentifier::KIND_USERNAME)
                ->where('status', AccountIdentifier::STATUS_ACTIVE)
                ->whereIn('user_id', $events->pluck('actor_user_id')->filter()->unique())
                ->pluck('display_value', 'user_id');

            $recent = $events->map(fn (AuditEvent $e) => [
                'id' => $e->id,
                'occurred_at' => app(SettingsRepository::class)->formatDateTime($e->occurred_at),
                'actor' => $e->actor_user_id ? ($usernames[$e->actor_user_id] ?? 'unknown') : 'system',
                'event_key' => $e->event_key,
                'outcome' => $e->outcome,
            ])->values()->all();
        }

        return Inertia::render('Admin/Dashboard', [
            'title' => 'Dashboard',
            'stats' => [
                'total' => (int) $counts->total,
                'active' => (int) $counts->active,
                'disabled' => (int) $counts->disabled,
                'must_change' => (int) $counts->must_change,
            ],
            'recent' => $recent,
            'canViewUsers' => $user->can('users.view'),
            'canManageUsers' => $user->can('users.manage'),
            'canViewAudit' => $canViewAudit,
        ]);
    }
}
