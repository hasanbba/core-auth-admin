<?php

namespace App\Branding;

use Illuminate\Http\UploadedFile;

/**
 * Storage rules for the uploaded logo and favicon.
 *
 * Files are written under the private storage path with generated names, so a
 * client file name never reaches the disk. A file is served only through
 * BrandingController::show while it is the current value of its setting, which
 * keeps replaced or removed images from staying reachable. SVG is deliberately
 * not accepted: it can carry scripts.
 */
final class BrandingFiles
{
    /** Asset name in the URL mapped to the setting key that stores its file name. */
    public const ASSETS = [
        'logo' => 'site.logo',
        'favicon' => 'site.favicon',
    ];

    /** Accepted generated names only: "<asset>-<16 hex>.<extension>". */
    public const FILENAME_PATTERN = '/^(logo|favicon)-[a-f0-9]{16}\.(png|jpg|jpeg|webp|ico)$/';

    /** Content type sent for each stored extension. */
    private const CONTENT_TYPES = [
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
    ];

    /** @return array<string, array<int, string>> */
    public static function rulesFor(string $asset): array
    {
        return match ($asset) {
            'logo' => ['file' => ['required', 'file', 'mimes:png,jpg,jpeg,webp', 'max:1024']],
            'favicon' => ['file' => ['required', 'file', 'mimes:png,webp,ico', 'max:512']],
            default => throw new \InvalidArgumentException("Unknown branding asset [{$asset}]."),
        };
    }

    public static function directory(): string
    {
        return storage_path('app/branding');
    }

    public static function path(string $filename): string
    {
        return self::directory().DIRECTORY_SEPARATOR.$filename;
    }

    public static function url(?string $filename): ?string
    {
        return $filename !== null && preg_match(self::FILENAME_PATTERN, $filename) === 1
            ? route('branding.show', ['filename' => $filename])
            : null;
    }

    public static function contentTypeFor(string $filename): string
    {
        $extension = pathinfo($filename, PATHINFO_EXTENSION);

        return self::CONTENT_TYPES[$extension] ?? 'application/octet-stream';
    }

    /**
     * Moves an already validated upload into private storage and returns its generated name.
     */
    public function store(UploadedFile $file, string $asset): string
    {
        $extension = strtolower((string) $file->guessExtension());

        if (! array_key_exists($extension, self::CONTENT_TYPES)) {
            throw new \RuntimeException('Unsupported image type.');
        }

        $filename = $asset.'-'.bin2hex(random_bytes(8)).'.'.$extension;

        if (! is_dir(self::directory())) {
            mkdir(self::directory(), 0700, true);
        }

        $file->move(self::directory(), $filename);

        return $filename;
    }

    /** Removes a stored file. Names that do not match the generated pattern are ignored. */
    public function delete(?string $filename): void
    {
        if ($filename === null || preg_match(self::FILENAME_PATTERN, $filename) !== 1) {
            return;
        }

        $path = self::path($filename);

        if (is_file($path)) {
            unlink($path);
        }
    }
}
