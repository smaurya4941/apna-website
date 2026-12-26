<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    /** URL for a stored image: a full URL, a file in public/images, or an upload on the public disk. */
    public static function url(?string $path): ?string
    {
        return match (true) {
            blank($path) => null,
            Str::startsWith($path, ['http://', 'https://']) => $path,
            Str::startsWith($path, 'images/') => asset($path),
            // Follows the address in use, so uploads also show on a local server.
            default => asset('storage/'.$path),
        };
    }

    /** Deletes an uploaded file. Links and files that belong to the project itself are left alone. */
    public static function delete(?string $path): void
    {
        if (filled($path) && ! Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
