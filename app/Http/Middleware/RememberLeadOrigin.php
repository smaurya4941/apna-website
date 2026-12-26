<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/** Remembers the first page and campaign of a visit, so a lead shows where it came from. */
class RememberLeadOrigin
{
    public const SESSION_KEY = 'lead_origin';

    private const CAMPAIGN_KEYS = ['utm_source', 'utm_medium', 'utm_campaign'];

    public function handle(Request $request, Closure $next): Response
    {
        $campaign = array_filter(
            $request->only(self::CAMPAIGN_KEYS),
            fn ($value) => is_string($value) && $value !== '',
        );

        if ($request->isMethod('GET') && ($campaign !== [] || ! $request->session()->has(self::SESSION_KEY))) {
            $request->session()->put(self::SESSION_KEY, array_map(
                fn (string $value) => Str::limit($value, 250, ''),
                ['landing_page' => '/'.ltrim($request->path(), '/'), ...$campaign],
            ));
        }

        return $next($request);
    }
}
