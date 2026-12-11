<?php

namespace App\Plugins;

/**
 * A package failed verification. The message is safe to show to an administrator
 * and never contains file contents, secrets or server paths.
 */
final class PluginPackageException extends \RuntimeException
{
}
