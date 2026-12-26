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

    /** Wide pictures also get a copy of this width, for phones and cards. See Media::srcset(). */
    public const SMALL_WIDTH = 800;

    /** The width is part of the file name, so pages know it without opening the file. */
    public static function store(UploadedFile $file, string $folder, int $maxWidth = 1600): string
    {
        $image = self::openUpright($file);

        if ($image === null) {
            return $file->store($folder, 'public');
        }

        $image = self::shrink($image, $maxWidth);
        $width = imagesx($image);
        $name = $folder.'/'.Str::random(40);
        $files = ["{$name}-w{$width}.webp" => self::webp($image)];

        if ($width > self::SMALL_WIDTH) {
            $files[$name.'-w'.self::SMALL_WIDTH.'.webp'] = self::webp(self::shrink($image, self::SMALL_WIDTH));
        }

        if (in_array('', $files, true)) {
            return $file->store($folder, 'public');
        }

        foreach ($files as $path => $contents) {
            Storage::disk('public')->put($path, $contents);
        }

        return array_key_first($files);
    }

    /** Fills the exact size link previews use, cut from the middle. JPG, because not every app shows WebP. */
    public static function storeForSharing(UploadedFile $file): string
    {
        $image = self::openUpright($file);

        // Outside the "share" folder, so nobody relies on its size.
        if ($image === null) {
            return $file->store('share-originals', 'public');
        }

        [$width, $height] = [imagesx($image), imagesy($image)];
        $scale = min($width / Seo::IMAGE_WIDTH, $height / Seo::IMAGE_HEIGHT);
        [$cutWidth, $cutHeight] = [(int) round(Seo::IMAGE_WIDTH * $scale), (int) round(Seo::IMAGE_HEIGHT * $scale)];

        $canvas = imagecreatetruecolor(Seo::IMAGE_WIDTH, Seo::IMAGE_HEIGHT);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled(
            $canvas, $image, 0, 0,
            intdiv($width - $cutWidth, 2), intdiv($height - $cutHeight, 2),
            Seo::IMAGE_WIDTH, Seo::IMAGE_HEIGHT, $cutWidth, $cutHeight,
        );

        ob_start();
        imagejpeg($canvas, null, 85);
        $path = Seo::IMAGE_FOLDER.'/'.Str::random(40).'.jpg';
        Storage::disk('public')->put($path, (string) ob_get_clean());

        return $path;
    }

    private static function shrink(GdImage $image, int $maxWidth): GdImage
    {
        if (imagesx($image) <= $maxWidth) {
            return $image;
        }

        return imagescale($image, $maxWidth, (int) max(1, round(imagesy($image) * $maxWidth / imagesx($image))), IMG_BICUBIC) ?: $image;
    }

    /** Empty when the picture could not be saved. */
    private static function webp(GdImage $image): string
    {
        ob_start();
        $saved = imagewebp($image, null, 82);
        $contents = (string) ob_get_clean();

        return $saved ? $contents : '';
    }

    /** Phones store portrait photos sideways, with the direction in the EXIF data. */
    private static function openUpright(UploadedFile $file): ?GdImage
    {
        $image = self::open($file);

        if ($image === null) {
            return null;
        }

        $turn = self::rotation($file);

        if ($turn !== 0) {
            $image = imagerotate($image, $turn, 0) ?: $image;
        }

        imagepalettetotruecolor($image);
        imagesavealpha($image, true);

        return $image;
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
