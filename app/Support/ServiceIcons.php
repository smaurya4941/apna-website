<?php

namespace App\Support;

/** Icons an editor can pick for a service. Views print them unescaped, so they never come from user input. */
class ServiceIcons
{
    private const PATHS = [
        'globe' => ['Website', 'M12 21a9 9 0 100-18 9 9 0 000 18zM3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9s-1 6.5-3.5 9c-2.5-2.5-3.5-5.5-3.5-9s1-6.5 3.5-9z'],
        'code' => ['Code', 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'],
        'mobile' => ['Mobile app', 'M8 2h8a2 2 0 012 2v16a2 2 0 01-2 2H8a2 2 0 01-2-2V4a2 2 0 012-2zM11 18h2'],
        'desktop' => ['Desktop', 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        'cart' => ['Online shop', 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
        'search' => ['Search', 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
        'chart' => ['Growth', 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
        'megaphone' => ['Marketing', 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z'],
        'users' => ['Customers', 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
        'database' => ['Data', 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4'],
        'bolt' => ['Speed', 'M13 10V3L4 14h7v7l9-11h-7z'],
        'shield' => ['Security', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
    ];

    /** @return array<string, array{label: string, svg: string}> */
    public static function all(): array
    {
        return array_map(fn (array $icon) => [
            'label' => $icon[0],
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="'.$icon[1].'"></path>',
        ], self::PATHS);
    }

    /** The key of a stored icon, or null when it is not one of the icons above. */
    public static function keyOf(?string $svg): ?string
    {
        foreach (self::all() as $key => $icon) {
            if ($icon['svg'] === $svg) {
                return $key;
            }
        }

        return null;
    }
}
