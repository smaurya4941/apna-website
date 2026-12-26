<?php

namespace App\Support;

use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Str;

/** Addresses, titles and pictures for search engines and link previews. */
class Seo
{
    public const DEFAULT_IMAGE = 'images/share-default.png';

    /** Folder on the public disk for pictures made by ImageUpload::storeForSharing(). */
    public const IMAGE_FOLDER = 'share';

    public const IMAGE_WIDTH = 1200;

    public const IMAGE_HEIGHT = 630;

    /** Address of a named route on the main domain. */
    public static function route(string $name, mixed $parameters = []): string
    {
        return self::root().rtrim(route($name, $parameters, false), '/');
    }

    /**
     * The one address search engines should list for the current page.
     * Only the page number is kept, so campaign tags and preselected services do not create copies.
     */
    public static function canonical(?Paginator $paginator = null): string
    {
        $path = trim(request()->path(), '/');
        $page = $paginator?->currentPage() ?? 1;

        return self::root().($path === '' ? '' : '/'.$path).($page > 1 ? '?page='.$page : '');
    }

    /** Adds the page number, so the pages of a list do not share one title or description. */
    public static function paged(string $text, Paginator $paginator): string
    {
        return $paginator->currentPage() > 1 ? "{$text} (page {$paginator->currentPage()})" : $text;
    }

    /**
     * The first picture that is set, then the company's own, then the default.
     * Width and height are only given when they are certain.
     *
     * @return array{url: string, width: ?int, height: ?int}
     */
    public static function image(?string ...$paths): array
    {
        $path = collect([...$paths, config('company.share_image')])->first(fn (?string $path) => filled($path)) ?? self::DEFAULT_IMAGE;
        $sized = $path === self::DEFAULT_IMAGE || Str::startsWith($path, self::IMAGE_FOLDER.'/');

        return [
            'url' => Media::url($path),
            'width' => $sized ? self::IMAGE_WIDTH : null,
            'height' => $sized ? self::IMAGE_HEIGHT : null,
        ];
    }

    /** On the live website always the domain from APP_URL, also when a visitor used another one (such as www). */
    private static function root(): string
    {
        $main = rtrim((string) config('app.url'), '/');
        $host = parse_url($main, PHP_URL_HOST);

        // A forgotten APP_URL must not send search engines to "localhost".
        return app()->isProduction() && $host && ! in_array($host, ['localhost', '127.0.0.1'], true)
            ? $main
            : rtrim(url('/'), '/');
    }
}
