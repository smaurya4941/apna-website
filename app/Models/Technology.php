<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Technology extends Model
{
    protected $fillable = ['name', 'slug'];

    /**
     * Ids for the given names. Missing technologies are created.
     *
     * @param  array<int, string>  $names
     * @return array<int, int>
     */
    public static function idsFor(array $names): array
    {
        return collect($names)
            ->map(fn (string $name) => trim($name))
            ->map(fn (string $name) => [$name, Str::slug($name, dictionary: ['.' => '-', '+' => '-plus', '#' => '-sharp'])])
            ->filter(fn (array $item) => $item[1] !== '')
            ->map(fn (array $item) => static::query()->firstOrCreate(['slug' => $item[1]], ['name' => $item[0]])->id)
            ->unique()
            ->values()
            ->all();
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }
}
