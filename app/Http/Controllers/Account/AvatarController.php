<?php

namespace App\Http\Controllers\Account;

use App\Avatars\AvatarStorage;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serves profile pictures to signed-in users. A picture is visible to its owner
 * and to anyone with core.user.read. Replaced or removed files are never served.
 */
class AvatarController extends Controller
{
    public function show(Request $request, string $filename): BinaryFileResponse
    {
        $ownerId = AvatarStorage::ownerId($filename);

        abort_if($ownerId === null, 404);

        $owner = User::query()->find($ownerId);

        abort_if($owner === null || $owner->avatar_path !== $filename, 404);

        $viewer = $request->user();

        abort_unless($viewer->id === $owner->id || $viewer->can('core.user.read'), 403);

        $path = AvatarStorage::path($filename);

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => AvatarStorage::contentTypeFor($filename),
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
