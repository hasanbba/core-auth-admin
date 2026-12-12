<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Stable registry identity for a plugin. Lifecycle state is separate from
 * administrative intent: intent records what an administrator asked for and
 * never starts, loads or runs plugin code by itself.
 */
class Plugin extends Model
{
    public const INTENT_ENABLED = 'enabled';

    public const INTENT_DISABLED = 'disabled';

    /** Initial lifecycle state for a registry identity created from a discovered manifest. */
    public const STATE_DISCOVERED = 'discovered';

    /** Lifecycle state after a verified package is installed without activation (LT-02). */
    public const STATE_INSTALLED_INACTIVE = 'installed_inactive';

    /**
     * Technically active (LT-03, PoC): the backend entry is loaded and its routes answer.
     * Requires administrative intent enabled and a verified installation. Deactivation returns to installed inactive.
     */
    public const STATE_ACTIVE = 'active';

    /** Uninstalled with data retained (LT-10). The registry identity and history stay. */
    public const STATE_UNINSTALLED_RETAINED = 'uninstalled_retained';

    /** Applicability placeholder until licensing is authorized; see PLUGIN_LICENSING_AND_ENTITLEMENTS. */
    public const APPLICABILITY_NOT_REQUIRED = 'not_required';

    protected $table = 'plugins';

    public $timestamps = false;

    protected $fillable = ['plugin_key', 'display_name', 'technical_state', 'applicability', 'administrative_intent'];
}
