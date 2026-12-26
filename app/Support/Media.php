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
            default => url(Storage::disk('public')->url($path)),
        };
    }
}
