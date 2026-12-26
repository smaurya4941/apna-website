<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = ['from_path', 'to_path', 'status_code'];

    protected $attributes = ['status_code' => 301];

    protected function casts(): array
    {
        return ['status_code' => 'integer'];
    }

    /** Paths are stored as "/old-page", without a trailing slash. */
    public function setFromPathAttribute(string $path): void
    {
        $this->attributes['from_path'] = self::normalize($path);
    }

    public static function forPath(string $path): ?self
    {
        $from = self::normalize($path);
        $redirect = static::query()->firstWhere('from_path', $from);

        // A redirect to itself would loop forever.
        return $redirect?->to_path === $from ? null : $redirect;
    }

    private static function normalize(string $path): string
    {
        return '/'.trim($path, '/');
    }
}
