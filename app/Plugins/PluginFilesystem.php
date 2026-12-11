<?php

namespace App\Plugins;

/**
 * Folder moves shared by install and uninstall.
 *
 * On Windows a freshly written folder can be locked for a moment by another
 * process (for example a virus scanner or the search indexer), and rename() then
 * fails with "Access is denied". Retrying a few times after a short pause handles
 * that. Other systems rename once, so the retry is not needed there.
 */
final class PluginFilesystem
{
    private const WINDOWS_ATTEMPTS = 5;

    private const WINDOWS_PAUSE_MICROSECONDS = 200000;

    /** Removes a file, link or folder tree. Missing paths are ignored. */
    public static function removeTree(string $path): void
    {
        if (is_link($path) || is_file($path)) {
            @unlink($path);

            return;
        }

        if (! is_dir($path)) {
            return;
        }

        foreach (array_diff(scandir($path) ?: [], ['.', '..']) as $item) {
            self::removeTree($path.DIRECTORY_SEPARATOR.$item);
        }

        @rmdir($path);
    }

    public static function renameFolder(string $from, string $to): bool
    {
        $attempts = PHP_OS_FAMILY === 'Windows' ? self::WINDOWS_ATTEMPTS : 1;

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            if (@rename($from, $to)) {
                return true;
            }

            if ($attempt < $attempts) {
                usleep(self::WINDOWS_PAUSE_MICROSECONDS);
            }
        }

        return false;
    }
}
