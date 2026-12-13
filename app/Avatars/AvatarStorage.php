<?php

namespace App\Avatars;

use Illuminate\Http\UploadedFile;

/**
 * Stores profile pictures under the private storage path.
 *
 * File names are generated and carry the owner's user id, so access can be
 * checked from the name alone. A picture is served only while it is the
 * account's current avatar_path, which keeps replaced or removed files
 * unreachable. SVG is not accepted because it can carry scripts.
 */
final class AvatarStorage
{
    /** Accepted generated names only: "avatar-<user id>-<16 hex>.<extension>". */
    public const FILENAME_PATTERN = '/^avatar-(\d+)-[a-f0-9]{16}\.(png|jpg|jpeg|webp)$/';

    private const CONTENT_TYPES = [
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
    ];

    /** Largest accepted picture, in kilobytes. */
    public const MAX_KILOBYTES = 1024;

    /** @return array<string, array<int, string>> */
    public static function rules(): array
    {
        return ['file' => ['required', 'file', 'mimes:png,jpg,jpeg,webp', 'max:'.self::MAX_KILOBYTES]];
    }

    public static function directory(): string
    {
        return storage_path('app/avatars');
    }

    public static function path(string $filename): string
    {
        return self::directory().DIRECTORY_SEPARATOR.$filename;
    }

    /** The user id encoded in a generated name, or null when the name does not match the pattern. */
    public static function ownerId(string $filename): ?int
    {
        return preg_match(self::FILENAME_PATTERN, $filename, $matches) === 1 ? (int) $matches[1] : null;
    }

    public static function url(?string $filename): ?string
    {
        return $filename !== null && self::ownerId($filename) !== null
            ? route('avatars.show', ['filename' => $filename])
            : null;
    }

    public static function contentTypeFor(string $filename): string
    {
        return self::CONTENT_TYPES[pathinfo($filename, PATHINFO_EXTENSION)] ?? 'application/octet-stream';
    }

    /** Moves a validated upload into private storage and returns its generated name. */
    public function store(UploadedFile $file, int $userId): string
    {
        $extension = strtolower((string) $file->guessExtension());

        if (! array_key_exists($extension, self::CONTENT_TYPES)) {
            throw new \RuntimeException('Unsupported image type.');
        }

        $filename = 'avatar-'.$userId.'-'.bin2hex(random_bytes(8)).'.'.$extension;

        if (! is_dir(self::directory())) {
            mkdir(self::directory(), 0700, true);
        }

        $file->move(self::directory(), $filename);

        return $filename;
    }

    /** Removes a stored picture. Names that do not match the generated pattern are ignored. */
    public function delete(?string $filename): void
    {
        if ($filename === null || self::ownerId($filename) === null) {
            return;
        }

        $path = self::path($filename);

        if (is_file($path)) {
            unlink($path);
        }
    }
}
