<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\RoleName;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrivateMediaController extends Controller
{
    public function show(Request $request, Media $media): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless($user && $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
            RoleName::TEKNISI->value,
            RoleName::PETUGAS_KESLING->value,
        ]), 403);

        abort_unless($media->disk === 'private', 403);

        $path = $media->getPath();
        abort_unless(file_exists($path), 404);

        return response()->file($path);
    }
}
