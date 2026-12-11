<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A registered version of a plugin. Installed inactive means files are in place
 * and recorded, but nothing is activated, loaded or run.
 */
class PluginVersion extends Model
{
    public const STATE_INSTALLED_INACTIVE = 'installed_inactive';

    /** Files removed by uninstall; the version record, digest and history are kept (LT-10). */
    public const STATE_UNINSTALLED_RETAINED = 'uninstalled_retained';

    protected $table = 'plugin_versions';

    public $timestamps = false;

    protected $fillable = ['plugin_id', 'version_label', 'package_digest', 'registration_state'];
}
