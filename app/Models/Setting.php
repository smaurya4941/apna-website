<?php

namespace App\Models;

use App\Support\CompanyDetails;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    private const CACHE_KEY = 'company_settings';

    /** Company details that can be changed without touching code. */
    public const KEYS = [
        'name', 'tagline', 'description', 'email', 'phone', 'whatsapp',
        'address.locality', 'address.country', 'address.country_code',
        'social.linkedin', 'social.instagram', 'social.facebook', 'social.github', 'social.x', 'social.youtube',
        'share_image', 'lead_emails',
    ];

    protected $fillable = ['key', 'value'];

    protected static function booted(): void
    {
        static::saved(fn () => self::forgetCache());
        static::deleted(fn () => self::forgetCache());
    }

    public static function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Put the saved values on top of the defaults in config/company.php. */
    public static function applyToConfig(): void
    {
        $saved = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()
            ->whereIn('key', self::KEYS)
            ->whereNotNull('value')
            ->pluck('value', 'key')
            ->all());

        if ($saved === []) {
            return;
        }

        $company = config('company');

        foreach ($saved as $key => $value) {
            Arr::set($company, $key, $value);
        }

        config([
            'company' => CompanyDetails::withLinks($company),
            'app.name' => $company['name'],
        ]);
    }
}
