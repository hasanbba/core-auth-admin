<?php

namespace App\Audit;

use InvalidArgumentException;

/**
 * Allow-list of audit context keys per event key (CORE-05, owner decision 2026-12-15).
 *
 * An event whose key is not listed, or whose context holds a key outside its list, is rejected
 * as a whole and nothing is stored. Keys that name secret material are rejected for every event,
 * even when listed, so a password, token, hash or secret can never reach audit storage.
 *
 * Adding an event or a context key is a reviewed change to this file and must be covered by a test.
 */
final class AuditContextPolicy
{
    /**
     * Event key => context keys that may be stored for it.
     *
     * @var array<string, list<string>>
     */
    public const EVENTS = [
        'account.avatar_changed' => ['action'],
        'account.name_changed' => ['from', 'to'],
        // route, capability and count are used by route-level denials (AUDIT-DENIAL scope); they carry names only.
        'authority.denied' => ['reason', 'role_key', 'route', 'capability', 'count'],
        'identifier.released' => ['released'],
        'password.changed' => ['other_sessions_revoked'],
        'password.reset' => ['sessions_revoked', 'all_sessions_revoked'],
        'password.reset_requested' => [],
        'plugin.activated' => ['version', 'state'],
        'plugin.activation_rejected' => ['reason'],
        'plugin.deactivated' => ['reason', 'state'],
        'plugin.deactivation_rejected' => ['reason'],
        'plugin.home_name_changed' => ['display_name'],
        'plugin.install_rejected' => ['reason'],
        'plugin.installed' => ['version', 'digest', 'state'],
        'plugin.intent_changed' => ['from', 'to'],
        'plugin.package_rejected' => ['reason'],
        'plugin.package_verified' => ['version', 'publisher', 'files', 'digest', 'staging_id'],
        'plugin.purged' => ['versions'],
        'plugin.reinstall_rejected' => ['reason'],
        'plugin.reinstalled' => ['version', 'digest', 'state'],
        'plugin.uninstall_rejected' => ['reason'],
        'plugin.uninstalled' => ['version', 'state'],
        'role.assigned' => ['role_key', 'protected_role', 'password_change_required', 'guard_revision'],
        'role.created' => ['status', 'permissions'],
        'role.disabled' => ['status_before', 'status_after', 'trashed_before', 'trashed_after'],
        'role.enabled' => ['status_before', 'status_after', 'trashed_before', 'trashed_after'],
        'role.exported' => ['rows'],
        'role.imported' => ['created', 'skipped'],
        'role.purged' => [],
        'role.restored' => ['status_before', 'status_after', 'trashed_before', 'trashed_after'],
        'role.revoked' => ['role_key'],
        'role.trashed' => ['status_before', 'status_after', 'trashed_before', 'trashed_after'],
        'role.updated' => ['status_before', 'status_after', 'permissions_added', 'permissions_removed'],
        'settings.branding_changed' => ['asset', 'action'],
        'settings.changed' => ['keys'],
        'user.created' => ['username'],
        'user.deactivated' => ['status_before', 'status_after'],
        'user.exported' => ['rows'],
        'user.restored' => ['status_before', 'status_after'],
        'user.updated' => ['status_before', 'status_after'],
    ];

    /**
     * Secret material by name: an exact name or a name ending in "_password", "_token" and so on.
     * It does not match names such as "password_change_required", which is a flag, not a secret.
     */
    private const SECRET_NAME_PATTERN = '/(^|_)(password|passwd|token|hash|secret|credential)s?$/i';

    /**
     * @param  array<string, mixed>  $context
     *
     * @throws InvalidArgumentException when the event or any context key is not allowed
     */
    public static function assertAllowed(string $eventKey, array $context): void
    {
        if (! array_key_exists($eventKey, self::EVENTS)) {
            throw new InvalidArgumentException("Audit event [{$eventKey}] is not in the allow-list.");
        }

        foreach (array_keys($context) as $key) {
            $name = (string) $key;

            if (preg_match(self::SECRET_NAME_PATTERN, $name) === 1) {
                throw new InvalidArgumentException("Audit context key [{$name}] names secret material and cannot be stored.");
            }

            if (! in_array($name, self::EVENTS[$eventKey], true)) {
                throw new InvalidArgumentException("Audit context key [{$name}] is not allowed for event [{$eventKey}].");
            }
        }
    }
}
