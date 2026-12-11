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

    protected $table = 'plugin_versions';

    public $timestamps = false;

    protected $fillable = ['plugin_id', 'version_label', 'package_digest', 'registration_state'];
}
