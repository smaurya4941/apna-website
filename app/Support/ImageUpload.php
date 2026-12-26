<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Stores photos from the admin panel as small WebP files, upright and without location data. */
class ImageUpload
{
    /** @return array<int, string> */
    public static function rules(): array
    {
        return ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'];
    }

    public static function store(UploadedFile $file, string $folder, int $maxWidth = 1600): string
    {
        $image = self::open($file);

        if ($image === null) {
            return $file->store($folder, 'public');
        }

        // Phones store portrait photos sideways, with the direction in the EXIF data.
        $turn = self::rotation($file);
        $width = $turn % 180 === 0 ? imagesx($image) : imagesy($image);

        if ($width > $maxWidth) {
            $image = imagescale($image, (int) max(1, round(imagesx($image) * $maxWidth / $width)), mode: IMG_BICUBIC) ?: $image;
        }

        if ($turn !== 0) {
            $image = imagerotate($image, $turn, 0) ?: $image;
        }

        imagepalettetotruecolor($image);
        imagesavealpha($image, true);

        ob_start();
        $saved = imagewebp($image, null, 82);
        $contents = (string) ob_get_clean();

        if (! $saved || $contents === '') {
            return $file->store($folder, 'public');
        }

        $path = $folder.'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    private static function open(UploadedFile $file): ?GdImage
    {
        $size = @getimagesize($file->getRealPath());

        if (! function_exists('imagewebp') || $size === false || ! self::fitsInMemory($size[0], $size[1])) {
            return null;
        }

        return @imagecreatefromstring($file->getContent()) ?: null;
    }

    private static function fitsInMemory(int $width, int $height): bool
    {
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        return $limit <= 0 || $width * $height * 6 < $limit - memory_get_usage(true);
    }

    private static function rotation(UploadedFile $file): int
    {
        if (! function_exists('exif_read_data') || $file->getMimeType() !== 'image/jpeg') {
            return 0;
        }

        return match (@exif_read_data($file->getRealPath())['Orientation'] ?? 1) {
            3 => 180,
            6 => 270,
            8 => 90,
            default => 0,
        };
    }
}
