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

    /** Smaller copy of an upload made by ImageUpload, or null when there is none. */
    public static function smallPath(?string $path): ?string
    {
        return preg_match('/^(.+)-w(\d+)\.webp$/', (string) $path, $match) && (int) $match[2] > ImageUpload::SMALL_WIDTH
            ? $match[1].'-w'.ImageUpload::SMALL_WIDTH.'.webp'
            : null;
    }

    /** Lets the browser pick the size that fits the screen. */
    public static function srcset(?string $path): ?string
    {
        $small = self::smallPath($path);

        if ($small === null) {
            return null;
        }

        preg_match('/-w(\d+)\.webp$/', $path, $match);

        return self::url($small).' '.ImageUpload::SMALL_WIDTH.'w, '.self::url($path)." {$match[1]}w";
    }

    /** Deletes an uploaded file. Links and files that belong to the project itself are left alone. */
    public static function delete(?string $path): void
    {
        if (filled($path) && ! Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            Storage::disk('public')->delete(array_filter([$path, self::smallPath($path)]));
        }
    }
}
